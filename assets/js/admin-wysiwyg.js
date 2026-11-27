/**
 * Indonesia Neuroscience Institute (INI) - Admin WYSIWYG & UI Interaction Script
 * Controls desktop & mobile responsive burger menu (hide/show), topbar search, and rich text multimedia editor
 */

document.addEventListener('DOMContentLoaded', function() {
  // 1. BURGER MENU CONTROLLER (DESKTOP COLLAPSE & MOBILE DRAWER)
  const burgerBtn = document.getElementById('adminBurgerBtn');
  const layoutWrapper = document.querySelector('.admin-layout-wrapper');
  const sidebar = document.getElementById('adminSidebar');
  const backdrop = document.getElementById('adminSidebarBackdrop');

  // Check saved sidebar preference for desktop
  if (window.innerWidth > 992) {
    const isCollapsed = localStorage.getItem('ini_sidebar_collapsed') === 'true';
    if (isCollapsed && layoutWrapper) {
      layoutWrapper.classList.add('sidebar-collapsed');
    }
  }

  function toggleSidebar() {
    if (window.innerWidth > 992) {
      // Desktop: Collapse / Expand sidebar
      if (layoutWrapper) {
        layoutWrapper.classList.toggle('sidebar-collapsed');
        const collapsed = layoutWrapper.classList.contains('sidebar-collapsed');
        localStorage.setItem('ini_sidebar_collapsed', collapsed ? 'true' : 'false');
      }
    } else {
      // Mobile / Tablet: Open / Close Drawer
      if (sidebar && sidebar.classList.contains('open')) {
        closeMobileSidebar();
      } else {
        openMobileSidebar();
      }
    }
  }

  function openMobileSidebar() {
    if (sidebar) sidebar.classList.add('open');
    if (backdrop) {
      backdrop.style.display = 'block';
      setTimeout(() => backdrop.style.opacity = '1', 10);
    }
    document.body.style.overflow = 'hidden';
  }

  function closeMobileSidebar() {
    if (sidebar) sidebar.classList.remove('open');
    if (backdrop) {
      backdrop.style.opacity = '0';
      setTimeout(() => backdrop.style.display = 'none', 250);
    }
    document.body.style.overflow = '';
  }

  if (burgerBtn) {
    burgerBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      toggleSidebar();
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', closeMobileSidebar);
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeMobileSidebar();
      closeAllModals();
    }
    // Command + K or Ctrl + K shortcut for search
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      const searchInput = document.getElementById('adminGlobalSearch');
      if (searchInput) searchInput.focus();
    }
  });

  // 2. WYSIWYG MULTIMEDIA EDITOR INITIALIZER
  initWysiwygEditors();
});

/**
 * Initializes rich WYSIWYG editor on any textarea marked with .wysiwyg-editor
 */
function initWysiwygEditors() {
  const textareas = document.querySelectorAll('textarea.wysiwyg-editor');
  textareas.forEach(function(textarea) {
    if (textarea.dataset.wysiwygInitialized) return;
    textarea.dataset.wysiwygInitialized = 'true';

    // Hide default textarea
    textarea.style.display = 'none';

    // Build WYSIWYG container
    const container = document.createElement('div');
    container.className = 'wysiwyg-container';

    // Build Toolbar
    const toolbar = document.createElement('div');
    toolbar.className = 'wysiwyg-toolbar';

    toolbar.innerHTML = `
      <select class="wysiwyg-select" data-cmd="formatBlock" title="Heading Style">
        <option value="p">Paragraph</option>
        <option value="h2">Heading 2</option>
        <option value="h3">Heading 3</option>
        <option value="h4">Heading 4</option>
        <option value="blockquote">Quote Block</option>
        <option value="pre">Code Block</option>
      </select>

      <div class="wysiwyg-divider"></div>

      <button type="button" class="wysiwyg-btn" data-cmd="bold" title="Bold (Ctrl+B)">
        <i class="bi bi-type-bold"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="italic" title="Italic (Ctrl+I)">
        <i class="bi bi-type-italic"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="underline" title="Underline (Ctrl+U)">
        <i class="bi bi-type-underline"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="strikeThrough" title="Strikethrough">
        <i class="bi bi-type-strikethrough"></i>
      </button>

      <div class="wysiwyg-divider"></div>

      <button type="button" class="wysiwyg-btn" data-cmd="justifyLeft" title="Align Left">
        <i class="bi bi-text-left"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="justifyCenter" title="Align Center">
        <i class="bi bi-text-center"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="justifyRight" title="Align Right">
        <i class="bi bi-text-right"></i>
      </button>

      <div class="wysiwyg-divider"></div>

      <button type="button" class="wysiwyg-btn" data-cmd="insertUnorderedList" title="Bullet List">
        <i class="bi bi-list-ul"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="insertOrderedList" title="Numbered List">
        <i class="bi bi-list-ol"></i>
      </button>

      <div class="wysiwyg-divider"></div>

      <!-- Multimedia Buttons -->
      <button type="button" class="wysiwyg-btn" data-action="insertLink" title="Insert Link">
        <i class="bi bi-link-45deg"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-action="insertImage" title="Insert Image (URL / File)">
        <i class="bi bi-image"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-action="insertVideo" title="Insert Video (YouTube / MP4)">
        <i class="bi bi-camera-video"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-action="insertTable" title="Insert Table">
        <i class="bi bi-table"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-cmd="removeFormat" title="Clear Formatting">
        <i class="bi bi-eraser"></i>
      </button>
      <button type="button" class="wysiwyg-btn" data-action="toggleFullscreen" title="Fullscreen">
        <i class="bi bi-arrows-fullscreen"></i>
      </button>
    `;

    // Build Editable Content Area
    const contentArea = document.createElement('div');
    contentArea.className = 'wysiwyg-content-area';
    contentArea.contentEditable = 'true';
    contentArea.innerHTML = textarea.value || '';

    // Synchronize content to textarea
    function syncContent() {
      textarea.value = contentArea.innerHTML;
    }
    contentArea.addEventListener('input', syncContent);
    contentArea.addEventListener('blur', syncContent);
    contentArea.addEventListener('keyup', syncContent);
    contentArea.addEventListener('paste', () => setTimeout(syncContent, 50));

    // Form submit protection
    const parentForm = textarea.closest('form');
    if (parentForm) {
      parentForm.addEventListener('submit', syncContent);
    }

    // Toolbar Command Events
    toolbar.querySelectorAll('button[data-cmd]').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const cmd = this.dataset.cmd;
        document.execCommand(cmd, false, null);
        contentArea.focus();
        syncContent();
      });
    });

    const formatSelect = toolbar.querySelector('select[data-cmd="formatBlock"]');
    if (formatSelect) {
      formatSelect.addEventListener('change', function() {
        const tag = this.value;
        document.execCommand('formatBlock', false, tag);
        contentArea.focus();
        syncContent();
      });
    }

    // Action Handlers (Link, Image, Video, Table, Fullscreen)
    toolbar.querySelectorAll('button[data-action]').forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const action = this.dataset.action;

        if (action === 'insertLink') {
          const url = prompt('Masukkan URL Link (contoh: https://ini.or.id/ atau #section):', 'https://');
          if (url && url !== 'https://') {
            document.execCommand('createLink', false, url);
            syncContent();
          }
        } else if (action === 'insertImage') {
          showImagePrompt(function(imgUrl, altText) {
            if (imgUrl) {
              const imgHtml = `<p><img src="${escapeHtml(imgUrl)}" alt="${escapeHtml(altText || 'INI Image')}" style="max-width:100%; height:auto; border-radius:8px; margin:12px 0; display:block;" /></p><p></p>`;
              document.execCommand('insertHTML', false, imgHtml);
              syncContent();
            }
          });
        } else if (action === 'insertVideo') {
          showVideoPrompt(function(videoUrl) {
            if (videoUrl) {
              let embedHtml = '';
              const ytMatch = videoUrl.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
              if (ytMatch) {
                embedHtml = `<div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:10px; margin:16px 0; border:1px solid #CBD5E1; background:#000;"><iframe src="https://www.youtube.com/embed/${ytMatch[1]}" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div><p></p>`;
              } else {
                embedHtml = `<p><video src="${escapeHtml(videoUrl)}" controls style="max-width:100%; height:auto; border-radius:10px; margin:16px 0; border:1px solid #CBD5E1; display:block;"></video></p><p></p>`;
              }
              document.execCommand('insertHTML', false, embedHtml);
              syncContent();
            }
          });
        } else if (action === 'insertTable') {
          const tableHtml = `
            <table style="width:100%; border-collapse:collapse; margin:14px 0; border:1px solid #E2E8F0;">
              <thead>
                <tr style="background:#F8FAFC; font-weight:700;">
                  <th style="padding:8px 12px; border:1px solid #CBD5E1;">Kolom 1</th>
                  <th style="padding:8px 12px; border:1px solid #CBD5E1;">Kolom 2</th>
                  <th style="padding:8px 12px; border:1px solid #CBD5E1;">Kolom 3</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="padding:8px 12px; border:1px solid #E2E8F0;">Data 1</td>
                  <td style="padding:8px 12px; border:1px solid #E2E8F0;">Data 2</td>
                  <td style="padding:8px 12px; border:1px solid #E2E8F0;">Data 3</td>
                </tr>
              </tbody>
            </table>
          `;
          document.execCommand('insertHTML', false, tableHtml);
          syncContent();
        } else if (action === 'toggleFullscreen') {
          container.classList.toggle('wysiwyg-fullscreen');
          if (container.classList.contains('wysiwyg-fullscreen')) {
            container.style.position = 'fixed';
            container.style.top = '0';
            container.style.left = '0';
            container.style.width = '100vw';
            container.style.height = '100vh';
            container.style.zIndex = '99999';
            contentArea.style.maxHeight = 'calc(100vh - 60px)';
            contentArea.style.height = 'calc(100vh - 60px)';
          } else {
            container.style.position = '';
            container.style.top = '';
            container.style.left = '';
            container.style.width = '';
            container.style.height = '';
            container.style.zIndex = '';
            contentArea.style.maxHeight = '520px';
            contentArea.style.height = '';
          }
        }
      });
    });

    // Assemble and attach
    container.appendChild(toolbar);
    container.appendChild(contentArea);
    textarea.parentNode.insertBefore(container, textarea.nextSibling);
  });
}

function escapeHtml(str) {
  return str.replace(/[&<>"']/g, function(m) {
    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m];
  });
}

function showImagePrompt(callback) {
  const url = prompt('Masukkan URL Gambar (contoh: assets/images/program_microscope.jpg, assets/images/neural-network-bg.jpg, atau URL https://...):', 'assets/images/program_microscope.jpg');
  if (url) {
    const alt = prompt('Teks Alternatif Gambar (Alt text):', 'Visual Program INI');
    callback(url, alt);
  }
}

function showVideoPrompt(callback) {
  const url = prompt('Masukkan URL Video YouTube (contoh: https://www.youtube.com/watch?v=VIDEO_ID) atau tautan berkas video .mp4:', 'https://www.youtube.com/watch?v=7bB_fV0Xlq8');
  if (url) {
    callback(url);
  }
}

function closeAllModals() {
  const modals = document.querySelectorAll('.admin-modal-backdrop');
  modals.forEach(m => m.style.display = 'none');
}
