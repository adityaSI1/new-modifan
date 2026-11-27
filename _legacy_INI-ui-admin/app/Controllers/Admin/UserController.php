<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\User;
use App\Models\Role;

class UserController extends AdminController {
    public function index(): void {
        $this->render('admin/users/index', [
            'current_page' => 'users_roles',
            'users' => User::allWithRoles(),
            'roles' => User::getRoles(),
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error'),
        ]);
    }

    public function store(): void {
        $this->save();
    }

    public function update(int $id): void {
        $this->save($id);
    }

    private function save(?int $id = null): void {
        $this->requirePost();
        $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $roleId = (int)($_POST['role_id'] ?? 0);
        $status = strtolower(trim((string)($_POST['status'] ?? 'active')));
        $roles = User::getRoles();
        $validRole = in_array($roleId, array_map('intval', array_column($roles, 'id')), true);
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$validRole || !in_array($status, ['active', 'pending', 'suspended'], true)) {
            $this->setFlash('error', 'Name, valid email, role, and status are required.');
            $this->redirect('index.php?page=admin/users');
        }
        $data = ['name' => $name, 'email' => $email, 'role_id' => $roleId, 'status' => $status];
        if (!$id) {
            $password = (string)($_POST['password'] ?? '');
            if (strlen($password) < 8) {
                $this->setFlash('error', 'A password of at least 8 characters is required.');
                $this->redirect('index.php?page=admin/users');
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        } elseif (!empty($_POST['password'])) {
            if (strlen((string)$_POST['password']) < 8) {
                $this->setFlash('error', 'Password must be at least 8 characters.');
                $this->redirect('index.php?page=admin/users');
            }
            $data['password'] = password_hash((string)$_POST['password'], PASSWORD_DEFAULT);
        }
        $ok = $id ? User::update($id, $data) : User::create($data);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'User saved successfully.' : 'Unable to save user. Email may already exist.');
        $this->redirect('index.php?page=admin/users');
    }

    public function delete(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();
        $ok = User::delete($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'User deleted.' : 'Unable to delete user.');
        $this->redirect('index.php?page=admin/users');
    }

    public function roleStore(): void {
        $this->requirePost(); $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = strtolower(trim((string)($_POST['slug'] ?? '')));
        if ($name === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) {
            $this->setFlash('error', 'Role name and a valid slug are required.');
        } else {
            $ok = Role::create(['name' => $name, 'slug' => $slug, 'description' => trim((string)($_POST['description'] ?? ''))]);
            $this->setFlash($ok ? 'success' : 'error', $ok ? 'Role created.' : 'Unable to create role.');
        }
        $this->redirect('index.php?page=admin/users');
    }

    public function roleUpdate(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $slug = strtolower(trim((string)($_POST['slug'] ?? '')));
        $ok = $name !== '' && preg_match('/^[a-z0-9-]+$/', $slug) && Role::update($id, ['name' => $name, 'slug' => $slug, 'description' => trim((string)($_POST['description'] ?? ''))]);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Role updated.' : 'Unable to update role.');
        $this->redirect('index.php?page=admin/users');
    }

    public function roleDelete(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $this->setFlash(Role::delete($id) ? 'success' : 'error', 'Role deleted.');
        $this->redirect('index.php?page=admin/users');
    }
}
