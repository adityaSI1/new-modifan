<?php
$pageTitle = "Pesan Masuk / Inbox Kontak";
require_once __DIR__ . '/admin_header.php';

use App\Models\ContactMessage;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleMessageAction();
}

$filterStatus = trim($_GET['status'] ?? '');
$searchQ = trim($_GET['q'] ?? '');
$messages = ContactMessage::search($searchQ, $filterStatus);

// Overall Counts for Statistics
$allMessages = ContactMessage::all('created_at DESC');
$totalMsgs = count($allMessages);
$newMsgs = 0;
$readMsgs = 0;
$repliedMsgs = 0;

foreach ($allMessages as $m) {
    $st = $m['status'] ?? 'New';
    if ($st === 'New') {
        $newMsgs++;
    } elseif ($st === 'Read') {
        $readMsgs++;
    } elseif ($st === 'Replied') {
        $repliedMsgs++;
    }
}
?>

<style>
.msg-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}
.msg-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(15, 23, 42, 0.65);
  backdrop-filter: blur(4px);
  z-index: 1060;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  box-sizing: border-box;
}
.msg-modal-card {
  background: #ffffff;
  border-radius: 14px;
  width: 100%;
  max-width: 650px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  animation: msgSlideUp 0.25s ease-out;
}
@keyframes msgSlideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
@media (max-width: 992px) {
  .msg-stat-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
  .msg-stat-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Page Header -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--text-main); margin-bottom:4px; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-inbox-fill" style="color:var(--admin-navy, #0B3A82);"></i> Pesan Masuk & Permintaan Kontak
    </h1>
    <p style="font-size:13px; color:var(--text-muted); margin:0;">
      Kelola dan tanggapi pertanyaan publik, proposal kolaborasi penelitian, dan permohonan keanggotaan institusi.
    </p>
  </div>
  <div>
    <a href="<?= BASE_URL ?>contact" target="_blank" class="admin-btn admin-btn-secondary">
      <i class="bi bi-box-arrow-up-right"></i> Formulir Kontak Publik &nearr;
    </a>
  </div>
</div>

<!-- Stat Cards -->
<div class="msg-stat-grid">
  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-envelope-fill"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Total Pesan</div>
      <div style="font-size:22px; font-weight:800; color:var(--text-main);"><?= number_format($totalMsgs) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#FEE2E2; color:#DC2626; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-bell-fill"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Pesan Baru (Unread)</div>
      <div style="font-size:22px; font-weight:800; color:#DC2626;"><?= number_format($newMsgs) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#FEF3C7; color:#B45309; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-envelope-open-fill"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Sudah Dibaca</div>
      <div style="font-size:22px; font-weight:800; color:#B45309;"><?= number_format($readMsgs) ?></div>
    </div>
  </div>

  <div class="admin-card" style="padding:18px 20px; display:flex; align-items:center; gap:16px;">
    <div style="width:46px; height:46px; border-radius:10px; background:#DCFCE7; color:#15803D; display:flex; align-items:center; justify-content:center; font-size:20px;">
      <i class="bi bi-check2-circle"></i>
    </div>
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:600; text-transform:uppercase;">Sudah Ditanggapi</div>
      <div style="font-size:22px; font-weight:800; color:#15803D;"><?= number_format($repliedMsgs) ?></div>
    </div>
  </div>
</div>

<!-- Search & Filter Toolbar -->
<div class="admin-card" style="padding:16px 20px; margin-bottom:20px;">
  <form action="<?= BASE_URL ?>admin/messages" method=GET" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap; flex:1;">
      <div style="position:relative; width:280px;">
        <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
        <input type="text" name="q" value="<?= e($searchQ) ?>" placeholder="Cari nama, email, subjek..." style="width:100%; padding:8px 12px 8px 34px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; box-sizing:border-box;">
      </div>

      <select name="status" style="padding:8px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; background:#fff;">
        <option value="">Semua Status</option>
        <option value="New" <?= $filterStatus === 'New' ? 'selected' : '' ?>>Pesan Baru (New)</option>
        <option value="Read" <?= $filterStatus === 'Read' ? 'selected' : '' ?>>Sudah Dibaca (Read)</option>
        <option value="Replied" <?= $filterStatus === 'Replied' ? 'selected' : '' ?>>Sudah Dibalas (Replied)</option>
      </select>

      <button type="submit" class="admin-btn admin-btn-primary">
        <i class="bi bi-funnel"></i> Filter
      </button>

      <?php if ($filterStatus || $searchQ): ?>
        <a href="<?= BASE_URL ?>admin/messages" class=admin-btn admin-btn-secondary">
          <i class="bi bi-x-circle"></i> Reset Filter
        </a>
      <?php endif; ?>
    </div>

    <div style="font-size:12.5px; color:var(--text-muted);">
      Ditemukan <strong style="color:var(--text-main);"><?= count($messages) ?></strong> pesan masuk
    </div>
  </form>
</div>

<!-- Messages Table -->
<div class="admin-card" style="padding:0; overflow:hidden;">
  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width:130px;">Waktu Masuk</th>
          <th style="width:220px;">Pengirim & Email</th>
          <th>Subjek & Cuplikan Pesan</th>
          <th style="width:110px; text-align:center;">Status</th>
          <th style="width:180px; text-align:right;">Aksi & Balas</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($messages)): ?>
          <tr>
            <td colspan="5" style="padding:36px; text-align:center; color:var(--text-muted);">
              <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px; color:#CBD5E1;"></i>
              Tidak ada pesan masuk yang sesuai dengan filter pencarian.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($messages as $msg): ?>
            <?php
            $isNew = ($msg['status'] ?? 'New') === 'New';
            $isReplied = ($msg['status'] ?? '') === 'Replied';
            ?>
            <tr style="background:<?= $isNew ? '#F0F9FF' : '#ffffff' ?>;">
              <td style="font-size:11.5px; color:#64748B; white-space:nowrap;">
                <?= date('d M Y', strtotime($msg['created_at'])) ?><br>
                <span style="color:#94A3B8;"><?= date('H:i', strtotime($msg['created_at'])) ?> WIB</span>
              </td>
              <td>
                <strong style="color:var(--text-main); font-size:13px;">
                  <?= e($msg['full_name'] ?? $msg['name'] ?? 'Pengunjung') ?>
                </strong>
                <br>
                <a href="mailto:<?= e($msg['email']) ?>" style="color:var(--primary, #0B57D0); font-size:12px; text-decoration:none;">
                  <?= e($msg['email']) ?>
                </a>
                <?php if (!empty($msg['institution'])): ?>
                  <div style="font-size:11px; color:#64748B; margin-top:2px;">
                    <i class="bi bi-building"></i> <?= e($msg['institution']) ?>
                  </div>
                <?php endif; ?>
              </td>
              <td style="max-width:380px;">
                <div style="font-weight:700; color:var(--text-main); font-size:13px; margin-bottom:3px;">
                  <?= e($msg['subject']) ?>
                </div>
                <div style="font-size:12px; color:#64748B; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.4;">
                  <?= e($msg['message']) ?>
                </div>
              </td>
              <td style="text-align:center;">
                <?php if ($isNew): ?>
                  <span class="badge" style="background:#FEE2E2; color:#DC2626; font-weight:700; font-size:11px;">
                    <i class="bi bi-circle-fill" style="font-size:7px;"></i> Baru
                  </span>
                <?php elseif ($isReplied): ?>
                  <span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:700; font-size:11px;">
                    <i class="bi bi-check2"></i> Dibalas
                  </span>
                <?php else: ?>
                  <span class="badge" style="background:#F1F5F9; color:#475569; font-weight:700; font-size:11px;">
                    Dibaca
                  </span>
                <?php endif; ?>
              </td>
              <td style="text-align:right; white-space:nowrap;">
                <div style="display:inline-flex; gap:5px; align-items:center;">
                  <!-- Read Full Detail Button -->
                  <button type="button" class="admin-btn admin-btn-primary admin-btn-sm" onclick="openMessageModal(<?= htmlspecialchars(json_encode($msg), ENT_QUOTES, 'UTF-8') ?>)" title="Baca Pesan Lengkap">
                    <i class="bi bi-eye"></i> Baca
                  </button>

                  <!-- Direct Email Reply -->
                  <a href="mailto:<?= e($msg['email']) ?>?subject=Re: <?= urlencode($msg['subject']) ?>" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm" title="Kirim Balasan Email">
                    <i class="bi bi-reply"></i>
                  </a>

                  <!-- Delete -->
                  <form action="<?= BASE_URL ?>admin/messages" method=POST" onsubmit="return confirm('Hapus pesan ini dari inbox?');" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                    <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" style="padding:4px 8px;" title="Hapus Pesan">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Message Reader & Details Modal -->
<div id="msgDetailModal" class="msg-modal-backdrop" style="display:none;" onclick="handleMsgBackdropClick(event)">
  <div class="msg-modal-card" id="msgModalCard">
    <div style="padding:20px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; background:#F8FAFC; border-radius:14px 14px 0 0;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:36px; height:36px; border-radius:8px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:18px;">
          <i class="bi bi-chat-left-text-fill"></i>
        </div>
        <div>
          <h3 style="font-size:16px; font-weight:800; color:var(--text-main); margin:0;">Rincian Pesan Kontak</h3>
          <span id="modalMsgDate" style="font-size:11.5px; color:#64748B;"></span>
        </div>
      </div>
      <button type="button" onclick="closeMessageModal()" style="background:none; border:none; color:#64748B; font-size:20px; cursor:pointer; line-height:1;">&times;</button>
    </div>

    <div style="padding:24px;">
      <!-- Sender Information Header -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px; margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
          <div>
            <div id="modalMsgSender" style="font-size:15px; font-weight:800; color:var(--text-main); margin-bottom:3px;"></div>
            <div style="display:flex; align-items:center; gap:8px;">
              <a id="modalMsgEmail" href="#" style="font-size:13px; color:var(--primary, #0B57D0); font-weight:600; text-decoration:none;"></a>
            </div>
            <div id="modalMsgInstitution" style="font-size:12px; color:#64748B; margin-top:4px;"></div>
          </div>
          <div id="modalMsgStatusBadge"></div>
        </div>
      </div>

      <!-- Subject -->
      <div style="margin-bottom:16px;">
        <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Subjek Pesan</label>
        <div id="modalMsgSubject" style="font-size:15px; font-weight:800; color:var(--navy, #0B3A82); margin-top:2px;"></div>
      </div>

      <!-- Message Content -->
      <div style="margin-bottom:24px;">
        <label style="font-size:11px; color:#64748B; font-weight:700; text-transform:uppercase;">Isi Pesan Lengkap</label>
        <div id="modalMsgBody" style="font-size:13.5px; color:#334155; line-height:1.6; background:#ffffff; border:1px solid #CBD5E1; border-radius:8px; padding:16px; min-height:120px; white-space:pre-wrap; margin-top:4px;"></div>
      </div>

      <!-- Quick Action Controls -->
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-top:1px solid #E2E8F0; padding-top:18px;">
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
          <!-- Reply via Email -->
          <a id="modalReplyMailBtn" href="#" target="_blank" class="admin-btn admin-btn-primary">
            <i class="bi bi-reply-fill"></i> Balas ke Pengirim
          </a>

          <!-- Toggle Status Form (Read) -->
          <form id="modalMarkReadForm" action="<?= BASE_URL ?>admin/messages" method=POST" style="display:inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="mark_read">
            <input type="hidden" name="id" id="modalFormIdRead" value="">
            <button type="submit" class="admin-btn admin-btn-secondary">
              <i class="bi bi-envelope-open"></i> Tandai Dibaca
            </button>
          </form>

          <!-- Toggle Status Form (Replied) -->
          <form id="modalMarkRepliedForm" action="<?= BASE_URL ?>admin/messages" method=POST" style="display:inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="mark_replied">
            <input type="hidden" name="id" id="modalFormIdReplied" value="">
            <button type="submit" class="admin-btn admin-btn-secondary" style="background:#F0FDF4; color:#15803D; border-color:#86EFAC;">
              <i class="bi bi-check2-all"></i> Tandai Selesai
            </button>
          </form>
        </div>

        <button type="button" onclick="closeMessageModal()" class="admin-btn admin-btn-secondary">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
function openMessageModal(msg) {
  if (!msg) return;

  document.getElementById('modalMsgDate').textContent = 'Diterima: ' + (msg.created_at || '-');
  document.getElementById('modalMsgSender').textContent = msg.full_name || msg.name || 'Pengunjung';
  
  const emailEl = document.getElementById('modalMsgEmail');
  emailEl.textContent = msg.email || '-';
  emailEl.href = 'mailto:' + (msg.email || '');

  document.getElementById('modalMsgInstitution').textContent = msg.institution ? ('Institusi: ' + msg.institution) : '';
  document.getElementById('modalMsgSubject').textContent = msg.subject || '(Tanpa Subjek)';
  document.getElementById('modalMsgBody').textContent = msg.message || '';

  const status = msg.status || 'New';
  const badgeEl = document.getElementById('modalMsgStatusBadge');
  if (status === 'New') {
    badgeEl.innerHTML = '<span class="badge" style="background:#FEE2E2; color:#DC2626; font-weight:700; font-size:12px;"><i class="bi bi-circle-fill" style="font-size:7px;"></i> Pesan Baru</span>';
  } else if (status === 'Replied') {
    badgeEl.innerHTML = '<span class="badge" style="background:#DCFCE7; color:#15803D; font-weight:700; font-size:12px;"><i class="bi bi-check2"></i> Sudah Dibalas</span>';
  } else {
    badgeEl.innerHTML = '<span class="badge" style="background:#F1F5F9; color:#475569; font-weight:700; font-size:12px;">Sudah Dibaca</span>';
  }

  // Reply Button Mailto
  document.getElementById('modalReplyMailBtn').href = 'mailto:' + encodeURIComponent(msg.email || '') + '?subject=Re: ' + encodeURIComponent(msg.subject || '');

  // Form IDs for actions
  document.getElementById('modalFormIdRead').value = msg.id || '';
  document.getElementById('modalFormIdReplied').value = msg.id || '';

  // Show / Hide buttons based on status
  document.getElementById('modalMarkReadForm').style.display = (status === 'New') ? 'inline' : 'none';
  document.getElementById('modalMarkRepliedForm').style.display = (status !== 'Replied') ? 'inline' : 'none';

  document.getElementById('msgDetailModal').style.display = 'flex';
}

function closeMessageModal() {
  document.getElementById('msgDetailModal').style.display = 'none';
}

function handleMsgBackdropClick(e) {
  if (e.target.id === 'msgDetailModal') {
    closeMessageModal();
  }
}

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeMessageModal();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
