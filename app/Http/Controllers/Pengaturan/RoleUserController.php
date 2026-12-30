<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Role;
use App\Models\RoleUser;
use App\Traits\LogAktivitasTrait;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RoleUserController extends Controller
{
    use LogAktivitasTrait;

    /**
     * Pastikan role default jabatan (Manager, SVP, Admin Berkas) tersedia
     * beserta row role_user untuk setiap menu.
     */
    public static function ensureDefaultRolesAndMenus(?string $connection = null): void
    {
        $conn = $connection ?: \Illuminate\Support\Facades\DB::getDefaultConnection();
        $db = \Illuminate\Support\Facades\DB::connection($conn);

        $existingRoles = $db->table('role')->get(['id', 'role']);
        $roleByLower = [];
        foreach ($existingRoles as $r) {
            $roleByLower[strtolower(trim((string) $r->role))] = (int) $r->id;
        }

        foreach (['Manager', 'SVP', 'Admin Berkas'] as $roleName) {
            $key = strtolower($roleName);
            if (! isset($roleByLower[$key])) {
                $newId = $db->table('role')->insertGetId(['role' => $roleName]);
                $roleByLower[$key] = (int) $newId;
            }
        }

        $menus = $db->table('menu')->get();
        if ($menus->isEmpty()) {
            return;
        }

        $targetRoles = $db->table('role')->get(['id', 'role']);
        foreach ($targetRoles as $roleRow) {
            $existingMenuIds = $db->table('role_user')
                ->where('id_role', $roleRow->id)
                ->pluck('id_menu')
                ->toArray();

            $missingMenus = $menus->whereNotIn('id', $existingMenuIds);
            if ($missingMenus->isEmpty()) {
                continue;
            }

            $inserts = [];
            foreach ($missingMenus as $menu) {
                $perm = self::buildDefaultPermissionForRole($roleRow->role, $menu);
                $inserts[] = [
                    'id_role' => $roleRow->id,
                    'id_menu' => $menu->id,
                    'lihat'   => $perm['lihat'],
                    'beranda' => $perm['beranda'],
                    'tambah'  => $perm['tambah'],
                    'edit'    => $perm['edit'],
                    'hapus'   => $perm['hapus'],
                ];
            }

            if (! empty($inserts)) {
                $db->table('role_user')->insert($inserts);
            }
        }
    }

    private static function buildDefaultPermissionForRole(string $roleName, object $menu): array
    {
        $roleLower = strtolower(trim($roleName));
        $routeName = strtolower(trim((string) ($menu->route_name ?? '')));
        $titleLower = strtolower(trim((string) ($menu->title ?? '')));
        $parentId = (int) ($menu->id_parent ?? 0);

        if ($roleLower === 'admin berkas') {
            // Admin Berkas bertugas memproses dari Proses Admin hingga Akad (+ akses Beranda, Siteplan Penjualan, Customer & Upload File)
            $fullRoutes = [
                'proses-admin.index',
                'proses-bank.index',
                'sp3k.index',
                'ppjb.index',
                'akad.index',
                'upload-file.index',
            ];
            $viewEditRoutes = [
                'customer.index',
            ];
            $viewOnlyRoutes = [
                'beranda.index',
                'siteplan-penjualan.index',
            ];
            // Parent menu containers required so sidebar displays children: Beranda(91), Siteplan(3), Transaksi(7), Customer(8)
            $parentTitles = ['siteplan', 'transaksi', 'customer'];

            if (in_array($routeName, $fullRoutes, true)) {
                return [
                    'lihat'   => (int) ($menu->lihat ?? 1),
                    'beranda' => 0,
                    'tambah'  => (int) ($menu->tambah ?? 0),
                    'edit'    => (int) ($menu->edit ?? 0),
                    'hapus'   => (int) ($menu->hapus ?? 0),
                ];
            }
            if (in_array($routeName, $viewEditRoutes, true)) {
                return [
                    'lihat'   => (int) ($menu->lihat ?? 1),
                    'beranda' => 0,
                    'tambah'  => 0,
                    'edit'    => (int) ($menu->edit ?? 0),
                    'hapus'   => 0,
                ];
            }
            if (in_array($routeName, $viewOnlyRoutes, true) || ($parentId === 0 && in_array($titleLower, $parentTitles, true))) {
                return [
                    'lihat'   => 1,
                    'beranda' => 0,
                    'tambah'  => 0,
                    'edit'    => 0,
                    'hapus'   => 0,
                ];
            }

            return ['lihat' => 0, 'beranda' => 0, 'tambah' => 0, 'edit' => 0, 'hapus' => 0];
        }

        if (in_array($roleLower, ['manager', 'svp'], true)) {
            // Manager & SVP: monitoring penuh dan akses operasional kecuali konfigurasi teknis hak akses/role/media
            $restrictedRoutes = [
                'pengaturan-profil.index',
                'pengaturan-media.index',
                'hak-akses.index',
                'role-user.index',
                'dashboard.index',
            ];
            if (in_array($routeName, $restrictedRoutes, true) || $titleLower === 'dashboard') {
                return ['lihat' => 0, 'beranda' => 0, 'tambah' => 0, 'edit' => 0, 'hapus' => 0];
            }
            if ($routeName === 'log-aktivitas.index' || $routeName === 'pengaturan-pengguna.index') {
                return [
                    'lihat'   => (int) ($menu->lihat ?? 1),
                    'beranda' => 0,
                    'tambah'  => 0,
                    'edit'    => 0,
                    'hapus'   => 0,
                ];
            }

            return [
                'lihat'   => (int) ($menu->lihat ?? 1),
                'beranda' => 0,
                'tambah'  => (int) ($menu->tambah ?? 0),
                'edit'    => (int) ($menu->edit ?? 0),
                'hapus'   => 0,
            ];
        }

        return ['lihat' => 0, 'beranda' => 0, 'tambah' => 0, 'edit' => 0, 'hapus' => 0];
    }

    public function index(Request $request)
    {
        self::ensureDefaultRolesAndMenus();
        $permissions = HakAksesController::getUserPermissions();

        $roles = Role::select('id', 'role')->orderBy('id')->get();

        return view('admin.pengaturan.role_user.index', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|string|max:100',
        ], [
            'role.required' => 'Nama Role wajib diisi.',
        ]);

        $namaRole = trim((string) $request->role);
        $exists = Role::whereRaw('LOWER(role) = ?', [strtolower($namaRole)])->first();
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Role "' . $exists->role . '" sudah tersedia.',
            ], 422);
        }

        $role = Role::create(['role' => $namaRole]);
        self::ensureDefaultRolesAndMenus();
        $this->logCreate('Role User', $role->id);

        return response()->json([
            'success' => true,
            'message' => 'Role "' . $role->role . '" berhasil ditambahkan.',
            'role'    => $role,
        ]);
    }

    public function getRoleUser(Request $request)
    {
        if (! $request->has('id_role') || empty($request->id_role)) {
            return response()->json(['data' => []]);
        }

        self::ensureDefaultRolesAndMenus();
        $permissions = $request->permissions;

        $hakAkses = RoleUser::with('menu')
            ->where('id_role', $request->id_role)
            ->get();

        $sorted = collect();

        $induk = $hakAkses->filter(fn ($row) => $row->menu && $row->menu->id_parent == 0)
            ->sortBy(fn ($row) => $row->menu->urutan ?? 0);

        foreach ($induk as $indukItem) {
            $sorted->push($indukItem);

            $anak = $hakAkses->filter(fn ($row) => $row->menu && $row->menu->id_parent == $indukItem->id_menu)
                ->sortBy(fn ($row) => $row->menu->urutan ?? 0);

            foreach ($anak as $anakItem) {
                $sorted->push($anakItem);
            }
        }

        return DataTables::of($sorted)
            ->addIndexColumn()
            ->addColumn('induk_menu', function ($row) {
                if (! $row->menu) {
                    return '-';
                }

                if ($row->menu->id_parent == 0) {
                    return 'Induk';
                }

                return Menu::find($row->menu->id_parent)?->title ?? 'Induk';
            })
            ->addColumn('title', fn ($row) => $row->menu->title ?? '-')
            ->addColumn('route_name', fn ($row) => $row->menu->route_name ?? '-')
            ->addColumn('lihat', function ($row) use ($permissions) {
                if (! $row->menu || $row->menu->lihat == 0) {
                    return '';
                }

                $checked = $row->lihat == 1 ? 'checked' : '';
                $disabled = ($permissions['edit'] ?? 1) == 0 ? 'disabled' : '';

                return "<div class='text-center'><input type='checkbox' class='form-check-input' name='lihat[{$row->id}]' $checked $disabled></div>";
            })
            ->addColumn('beranda', function ($row) use ($permissions) {
                if (! $row->menu || $row->menu->title === 'Beranda' || $row->menu->route_name === '#') {
                    return '';
                }

                $checked = $row->beranda == 1 ? 'checked' : '';
                $disabled = ($permissions['edit'] ?? 1) == 0 ? 'disabled' : '';

                return "<div class='text-center'><input type='checkbox' class='form-check-input' name='beranda[{$row->id}]' $checked $disabled></div>";
            })
            ->addColumn('tambah', function ($row) use ($permissions) {
                if (! $row->menu || $row->menu->tambah == 0) {
                    return '';
                }

                $checked = $row->tambah == 1 ? 'checked' : '';
                $disabled = ($permissions['edit'] ?? 1) == 0 ? 'disabled' : '';

                return "<div class='text-center'><input type='checkbox' class='form-check-input' name='tambah[{$row->id}]' $checked $disabled></div>";
            })
            ->addColumn('edit', function ($row) use ($permissions) {
                if (! $row->menu || $row->menu->edit == 0) {
                    return '';
                }

                $checked = $row->edit == 1 ? 'checked' : '';
                $disabled = ($permissions['edit'] ?? 1) == 0 ? 'disabled' : '';

                return "<div class='text-center'><input type='checkbox' class='form-check-input' name='edit[{$row->id}]' $checked $disabled></div>";
            })
            ->addColumn('hapus', function ($row) use ($permissions) {
                if (! $row->menu || $row->menu->hapus == 0) {
                    return '';
                }

                $checked = $row->hapus == 1 ? 'checked' : '';
                $disabled = ($permissions['edit'] ?? 1) == 0 ? 'disabled' : '';

                return "<div class='text-center'><input type='checkbox' class='form-check-input' name='hapus[{$row->id}]' $checked $disabled></div>";
            })
            ->rawColumns(['induk_menu', 'beranda', 'title', 'route_name', 'lihat', 'tambah', 'edit', 'hapus'])
            ->make(true);
    }

    public function updateRoleUser(Request $request)
    {
        $hakAksesData = $request->hak_akses_data;

        $allIds = collect($hakAksesData)->map(function ($item) {
            return array_keys($item);
        })->flatten()->unique();

        foreach ($allIds as $id) {
            $hakAkses = RoleUser::where('id', $id)->first();
            if ($hakAkses) {
                $hakAkses->lihat = $hakAksesData['lihat'][$id] ?? 0;
                $hakAkses->beranda = $hakAksesData['beranda'][$id] ?? 0;
                $hakAkses->tambah = $hakAksesData['tambah'][$id] ?? 0;
                $hakAkses->edit = $hakAksesData['edit'][$id] ?? 0;
                $hakAkses->hapus = $hakAksesData['hapus'][$id] ?? 0;
                $hakAkses->save();
            }
        }

        $this->logEdit('Role User', $request->id_role);

        return response()->json([
            'success' => true,
            'message' => 'Role User telah diperbarui.',
        ]);
    }
}
