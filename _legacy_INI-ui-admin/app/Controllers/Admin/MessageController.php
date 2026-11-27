<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\ContactMessage;

class MessageController extends AdminController {
    public function index(): void {
        $messages = ContactMessage::search(trim((string)($_GET['search'] ?? '')), (string)($_GET['status'] ?? ''));
        $this->render('admin/messages/index', ['current_page'=>'contact_messages', 'messages'=>$messages, 'flash_success'=>$this->getFlash('success'), 'flash_error'=>$this->getFlash('error')]);
    }
    public function update(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $status = (string)($_POST['status'] ?? '');
        if (!in_array($status, ['New','Read','Replied'], true)) $ok = false;
        else $ok = ContactMessage::update($id, ['status'=>$status]);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Message status updated.' : 'Unable to update message.');
        $this->redirect('index.php?page=admin/messages');
    }
    public function delete(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $ok = ContactMessage::delete($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Message deleted.' : 'Unable to delete message.');
        $this->redirect('index.php?page=admin/messages');
    }
}
