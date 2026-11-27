/* =========================================================
   HOMEPAGE BUILDER - JAVASCRIPT
   ========================================================= */

(function () {
    'use strict';

    // ---------- Homepage Sections Data
    const SECTIONS = [
        { id: 'hero',     num: '1', name: { en: 'Hero Banner', id: 'Hero Banner' }, desc: { en: 'Main banner with headline and CTA', id: 'Banner utama dengan judul dan CTA' }, icon: 'bi-window-dock', meta: { title: 'Edit Hero Banner', subtitle: 'Update the hero section that appears at the top of the homepage.' } },
        { id: 'numbers',  num: '2', name: { en: 'Key Statistics', id: 'Statistik Utama' }, desc: { en: 'Numbers and impact metrics', id: 'Angka dan metrik dampak' }, icon: 'bi-bar-chart-line', meta: { title: 'Edit Key Statistics', subtitle: 'Configure the statistics displayed on the homepage.' } },
        { id: 'focus',    num: '3', name: { en: 'Focus Areas', id: 'Bidang Fokus' }, desc: { en: 'Our main focus areas', id: 'Bidang fokus utama kami' }, icon: 'bi-diagram-3', meta: { title: 'Edit Focus Areas', subtitle: 'Configure focus area cards on homepage.' } },
        { id: 'events',   num: '4', name: { en: 'Upcoming Events', id: 'Acara Mendatang' }, desc: { en: 'Featured upcoming events', id: 'Acara mendatang unggulan' }, icon: 'bi-calendar-event', meta: { title: 'Edit Upcoming Events', subtitle: 'Select and manage upcoming events on homepage.' } },
        { id: 'news',     num: '5', name: { en: 'Latest News', id: 'Berita Terbaru' }, desc: { en: 'Recent news and announcements', id: 'Berita dan pengumuman terkini' }, icon: 'bi-newspaper', meta: { title: 'Edit Latest News', subtitle: 'Configure the latest news section on homepage.' } },
        { id: 'programs', num: '6', name: { en: 'Featured Programs', id: 'Program Unggulan' }, desc: { en: 'Highlight key programs', id: 'Sorot program utama' }, icon: 'bi-journal-bookmark', meta: { title: 'Edit Featured Programs', subtitle: 'Select programs to be featured on homepage.' } },
        { id: 'partners', num: '7', name: { en: 'Partners', id: 'Mitra' }, desc: { en: 'Logos of strategic partners', id: 'Logo mitra strategis' }, icon: 'bi-handshake', meta: { title: 'Edit Partners', subtitle: 'Configure partner logos displayed on homepage.' } },
        { id: 'cta',      num: '8', name: { en: 'Footer CTA', id: 'CTA Footer' }, desc: { en: 'Call to action before footer', id: 'Ajakan bertindak sebelum footer' }, icon: 'bi-megaphone-fill', meta: { title: 'Edit Footer CTA', subtitle: 'Call-to-action banner before footer.' } }
    ];

    // Mock media library images
    const MEDIA_IMAGES = [
        { id: 1, name: 'neuroscience-lab.jpg', url: 'https://images.unsplash.com/photo-1559757175-5700dde675bc?w=600&h=400&fit=crop' },
        { id: 2, name: 'brain-research.jpg', url: 'https://images.unsplash.com/photo-1551076805-e1869033e561?w=600&h=400&fit=crop' },
        { id: 3, name: 'scientific-team.jpg', url: 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600&h=400&fit=crop' },
        { id: 4, name: 'conference-event.jpg', url: 'https://images.unsplash.com/photo-1475721025505-c089746615e4?w=600&h=400&fit=crop' },
        { id: 5, name: 'medical-research.jpg', url: 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=600&h=400&fit=crop' },
        { id: 6, name: 'neuroimaging.jpg', url: 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600&h=400&fit=crop' },
        { id: 7, name: 'mri-brain.jpg', url: 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&h=400&fit=crop' },
        { id: 8, name: 'team-collaboration.jpg', url: 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=400&fit=crop' },
        { id: 9, name: 'education-workshop.jpg', url: 'https://images.unsplash.com/photo-1524178232363-1fb2b075b0c3?w=600&h=400&fit=crop' },
        { id: 10, name: 'public-health.jpg', url: 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=600&h=400&fit=crop' },
        { id: 11, name: 'laboratory.jpg', url: 'https://images.unsplash.com/photo-1581094794328-28b8c62b2b60?w=600&h=400&fit=crop' },
        { id: 12, name: 'young-scientist.jpg', url: 'https://images.unsplash.com/photo-1580894894513-541e068a3e2b?w=600&h=400&fit=crop' },
    ];

    // State
    const state = {
        activeSection: 'hero',
        activeLang: 'en',
        sectionVisibility: Object.fromEntries(SECTIONS.map(s => [s.id, true])),
        sectionOrder: SECTIONS.map(s => s.id),
        mediaTargetField: null,
        selectedMediaId: null,
        isDirty: false,
        editingStatId: null
    };

    // Utility
    const $  = (sel, ctx=document) => ctx.querySelector(sel);
    const $$ = (sel, ctx=document) => Array.from(ctx.querySelectorAll(sel));

    // ---------- Render Sections List
    function renderSectionsList() {
        const listEl = $('#sectionsList');
        if (!listEl) return;
        listEl.innerHTML = '';
        state.sectionOrder.forEach(sId => {
            const s = SECTIONS.find(x => x.id === sId);
            if (!s) return;
            const visible = state.sectionVisibility[sId];
            const active = state.activeSection === sId;
            const item = document.createElement('div');
            item.className = 'section-item' + (active ? ' active' : '');
            item.dataset.sectionId = sId;
            item.innerHTML = `
                <span class="section-drag" draggable="true" title="Drag to reorder"><i class="bi bi-list"></i></span>
                <div class="section-icon-wrap"><i class="bi ${s.icon}"></i></div>
                <div class="section-info">
                    <div class="section-number">${s.num}</div>
                    <div class="section-name">${s.name[state.activeLang] || s.name.en}</div>
                    <div class="section-desc">${s.desc[state.activeLang] || s.desc.en}</div>
                </div>
                <div class="section-toggle-wrap">
                    <div class="section-toggle ${visible ? 'on' : ''}" data-visibility="${sId}" title="${visible ? 'Visible' : 'Hidden'}"></div>
                </div>
            `;
            listEl.appendChild(item);
        });
        bindSectionEvents();
    }

    function bindSectionEvents() {
        $$('.section-item').forEach(item => {
            item.addEventListener('click', e => {
                if (e.target.closest('.section-toggle') || e.target.closest('.section-drag')) return;
                selectSection(item.dataset.sectionId);
            });
        });
        $$('.section-toggle').forEach(tg => {
            tg.addEventListener('click', e => {
                e.stopPropagation();
                const sid = tg.dataset.visibility;
                state.sectionVisibility[sid] = !state.sectionVisibility[sid];
                tg.classList.toggle('on', state.sectionVisibility[sid]);
                tg.title = state.sectionVisibility[sid] ? 'Visible' : 'Hidden';
                if (state.activeSection === sid) {
                    const visChk = $('#editorSectionVisible');
                    if (visChk) visChk.checked = state.sectionVisibility[sid];
                }
                syncInlinePreviewVisibility();
                renderHomepagePreview();
                markDirty();
            });
        });
        // Drag & drop simple reorder
        let dragId = null;
        $$('.section-drag').forEach(h => {
            const item = h.closest('.section-item');
            h.addEventListener('dragstart', e => {
                dragId = item.dataset.sectionId;
                item.style.opacity = '0.4';
            });
            h.addEventListener('dragend', e => {
                item.style.opacity = '';
                dragId = null;
            });
        });
        $$('.section-item').forEach(item => {
            item.addEventListener('dragover', e => {
                e.preventDefault();
                if (!dragId || dragId === item.dataset.sectionId) return;
                const overId = item.dataset.sectionId;
                const from = state.sectionOrder.indexOf(dragId);
                const to = state.sectionOrder.indexOf(overId);
                state.sectionOrder.splice(from, 1);
                state.sectionOrder.splice(to, 0, dragId);
                renderSectionsList();
                markDirty();
            });
        });
    }

    function selectSection(sId) {
        state.activeSection = sId;
        $$('.section-item').forEach(i => i.classList.toggle('active', i.dataset.sectionId === sId));
        $$('.section-editor').forEach(ed => ed.classList.toggle('d-none', ed.dataset.section !== sId));
        const s = SECTIONS.find(x => x.id === sId);
        if (s) {
            $('#editorTitle').textContent = s.meta.title;
            $('#editorSubtitle').textContent = s.meta.subtitle;
        }
        const visChk = $('#editorSectionVisible');
        if (visChk) visChk.checked = !!state.sectionVisibility[sId];
        const body = $('#editorBody');
        if (body) body.scrollTop = 0;
    }

    // ---------- Language Tabs
    function bindLangTabs() {
        document.addEventListener('click', e => {
            const tab = e.target.closest('.lang-tab');
            if (!tab) return;
            const editor = tab.closest('.section-editor');
            if (!editor) return;
            const lang = tab.dataset.lang;
            state.activeLang = lang;
            $$('.lang-tab', editor).forEach(t => t.classList.toggle('active', t === tab));
            $$('.lang-field', editor).forEach(f => {
                f.classList.toggle('d-none', f.dataset.lang !== lang);
            });
            renderSectionsList();
        });
    }

    // ---------- Add / Remove Repeatable Items
    function bindRepeatables() {
        // Statistics
        $('#addStatisticBtn')?.addEventListener('click', () => {
            const grid = $('#statisticsGrid');
            const id = Date.now();
            const card = document.createElement('div');
            card.className = 'ini-card statistic-item';
            card.dataset.statId = id;
            card.innerHTML = `
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="stat-drag-handle"><i class="bi bi-grip-vertical text-muted"></i></span>
                        <div class="stat-icon-sm" style="background: var(--ini-very-light-blue); color: var(--ini-primary-blue);"><i class="bi bi-stars"></i></div>
                    </div>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-xs p-1 text-primary edit-stat-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
                        <button type="button" class="btn btn-xs p-1 text-danger remove-stat-btn" title="Remove"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
                <div class="stat-value-sm" data-field="stat_value">0</div>
                <div class="stat-label-sm text-muted" data-field="stat_label">New Statistic</div>
                <div class="stat-visibility-row mt-2">
                    <label class="form-check form-switch mb-0" style="font-size: 0.75rem;">
                        <input class="form-check-input form-check-input-sm" type="checkbox" checked> Visible
                    </label>
                </div>`;
            grid.appendChild(card);
            markDirty();
        });

        document.addEventListener('click', e => {
            // Remove statistic
            if (e.target.closest('.remove-stat-btn')) {
                const btn = e.target.closest('.remove-stat-btn');
                const card = btn.closest('.statistic-item');
                if (card && confirm('Remove this statistic?')) {
                    card.remove();
                    markDirty();
                }
            }
            // Edit statistic -> open modal
            if (e.target.closest('.edit-stat-btn')) {
                const btn = e.target.closest('.edit-stat-btn');
                const card = btn.closest('.statistic-item');
                if (!card) return;
                state.editingStatId = card.dataset.statId;
                const val = card.querySelector('[data-field="stat_value"]')?.textContent || '';
                const lbl = card.querySelector('[data-field="stat_label"]')?.textContent || '';
                const suf = card.dataset.statSuffix || '';
                const ord = card.dataset.statOrder || '1';
                const iconEl = card.querySelector('.stat-icon-sm i');
                const icn = iconEl?.className || 'bi bi-stars';
                $('#statEditLabel').value = lbl;
                $('#statEditValue').value = val;
                $('#statEditSuffix').value = suf;
                $('#statEditOrder').value = ord;
                $('#statEditIcon').value = icn;
                const modal = new bootstrap.Modal('#statEditModal');
                modal.show();
            }
            // Save stat edit
            if (e.target.id === 'saveStatEditBtn') {
                const card = $(`.statistic-item[data-stat-id="${state.editingStatId}"]`);
                if (card) {
                    const vf = card.querySelector('[data-field="stat_value"]');
                    const lf = card.querySelector('[data-field="stat_label"]');
                    const suf = $('#statEditSuffix').value || '';
                    const ord = $('#statEditOrder').value || '1';
                    const icn = $('#statEditIcon').value || 'bi bi-stars';
                    if (vf) vf.textContent = $('#statEditValue').value;
                    if (lf) lf.textContent = $('#statEditLabel').value;
                    card.dataset.statSuffix = suf;
                    card.dataset.statOrder = ord;
                    const iconEl = card.querySelector('.stat-icon-sm i');
                    if (iconEl) iconEl.className = icn;
                    // sort statistics by display order
                    const grid = $('#statisticsGrid');
                    if (grid) {
                        const items = Array.from(grid.children).sort((a,b) => {
                            const oa = parseInt(a.dataset.statOrder || '999', 10);
                            const ob = parseInt(b.dataset.statOrder || '999', 10);
                            return oa - ob;
                        });
                        items.forEach(it => grid.appendChild(it));
                    }
                    markDirty();
                }
                bootstrap.Modal.getInstance('#statEditModal')?.hide();
            }
            // Remove focus area
            if (e.target.closest('.remove-focus-btn')) {
                const item = e.target.closest('.focus-item');
                if (item && confirm('Remove this focus area?')) {
                    item.remove();
                    markDirty();
                }
            }
            // Remove program
            if (e.target.closest('.remove-program-btn')) {
                const item = e.target.closest('.program-item');
                if (item && confirm('Remove this featured program?')) {
                    item.remove();
                    markDirty();
                }
            }
            // Remove partner
            if (e.target.closest('.remove-partner-btn')) {
                const item = e.target.closest('.partner-item');
                if (item && confirm('Remove this partner?')) {
                    item.remove();
                    markDirty();
                }
            }
        });

        // Add Focus Area
        $('#addFocusBtn')?.addEventListener('click', () => {
            const list = $('#focusItemsList');
            const id = Date.now();
            const item = document.createElement('div');
            item.className = 'ini-card focus-item mb-2';
            item.dataset.focusId = id;
            item.innerHTML = `
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <div class="d-flex gap-2 align-items-start flex-grow-1" style="min-width: 0;">
                        <span class="stat-drag-handle mt-1"><i class="bi bi-grip-vertical text-muted"></i></span>
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="row g-2">
                                <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name EN</label><input type="text" class="form-control form-control-sm" placeholder="Focus area name (EN)"></div>
                                <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name ID</label><input type="text" class="form-control form-control-sm" placeholder="Nama bidang (ID)"></div>
                                <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label><input type="text" class="form-control form-control-sm" placeholder="Short description (EN)"></div>
                                <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label><input type="text" class="form-control form-control-sm" placeholder="Deskripsi singkat (ID)"></div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-1 align-items-center">
                        <label class="form-check form-switch mb-0 me-2"><input class="form-check-input form-check-input-sm" type="checkbox" checked></label>
                        <button type="button" class="btn btn-xs p-1 text-danger remove-focus-btn"><i class="bi bi-trash"></i></button>
                    </div>
                </div>`;
            list.appendChild(item);
            markDirty();
        });

        // Add Featured Program
        $('#addProgramBtn')?.addEventListener('click', () => {
            const list = $('#programsList');
            const id = Date.now();
            const item = document.createElement('div');
            item.className = 'ini-card program-item mb-2';
            item.dataset.programId = id;
            item.innerHTML = `
                <div class="d-flex gap-2 align-items-start flex-wrap">
                    <span class="stat-drag-handle mt-2"><i class="bi bi-grip-vertical text-muted"></i></span>
                    <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=120&h=120&fit=crop" class="program-thumb-mini rounded" alt="">
                    <div class="flex-grow-1" style="min-width: 0;">
                        <div class="row g-2 mb-2">
                            <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Title EN</label><input type="text" class="form-control form-control-sm" placeholder="Program title (EN)"></div>
                            <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Title ID</label><input type="text" class="form-control form-control-sm" placeholder="Judul program (ID)"></div>
                            <div class="col-md-12"><label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                <select class="form-select form-select-sm"><option>Education</option><option>Research</option><option>Community</option></select>
                            </div>
                            <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label><input type="text" class="form-control form-control-sm" placeholder="Short description (EN)"></div>
                            <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label><input type="text" class="form-control form-control-sm" placeholder="Deskripsi singkat (ID)"></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-4"><label class="form-label mb-1" style="font-size: 0.7rem;">CTA EN</label><input type="text" class="form-control form-control-sm" placeholder="CTA Text EN" value="Learn More"></div>
                            <div class="col-md-4"><label class="form-label mb-1" style="font-size: 0.7rem;">CTA ID</label><input type="text" class="form-control form-control-sm" placeholder="CTA Text ID" value="Selengkapnya"></div>
                            <div class="col-md-4"><label class="form-label mb-1" style="font-size: 0.7rem;">CTA URL</label><input type="text" class="form-control form-control-sm" placeholder="CTA URL" value="#"></div>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-1 align-items-end">
                        <label class="form-check form-switch mb-0"><input class="form-check-input form-check-input-sm" type="checkbox" checked></label>
                        <button type="button" class="btn btn-xs p-1 text-danger remove-program-btn"><i class="bi bi-trash"></i></button>
                    </div>
                </div>`;
            list.appendChild(item);
            markDirty();
        });

        // Add Partner
        $('#addPartnerBtn')?.addEventListener('click', () => {
            const grid = $('#partnersGrid');
            const id = Date.now();
            const codes = ['NEW', 'PT', 'UNIV', 'MIT', 'POL', 'ORG'];
            const code = codes[Math.floor(Math.random()*codes.length)];
            const colors = [
                ['var(--ini-very-light-blue)', 'var(--ini-primary-navy)'],
                ['#fee2e2', '#b91c1c'],
                ['#dcfce7', '#15803d'],
                ['#e0e7ff', '#4338ca'],
                ['#fef3c7', '#b45309']
            ];
            const [bg, col] = colors[Math.floor(Math.random()*colors.length)];
            const item = document.createElement('div');
            item.className = 'ini-card partner-item p-2';
            item.dataset.partnerId = id;
            item.innerHTML = `
                <div class="partner-logo-wrap mb-2" id="partner_logo_${id}_preview">
                    <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height:60px; background:${bg}; color:${col}; font-weight:700; font-size:0.85rem;">${code}</div>
                </div>
                <div class="mb-1">
                    <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_${id}" style="font-size: 0.7rem;">
                        <i class="bi bi-image me-1"></i> Change Logo
                    </button>
                </div>
                <div class="mb-1">
                    <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                    <input type="text" class="form-control form-control-sm partner-name-mini" value="New Partner Name">
                </div>
                <div class="mb-1">
                    <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                    <select class="form-select form-select-sm partner-cat-select">
                        <option>Academic</option>
                        <option>Hospital</option>
                        <option>International</option>
                        <option>Government</option>
                        <option>Corporate</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                    <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="#">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-check form-switch mb-0"><input class="form-check-input form-check-input-sm" type="checkbox" checked></label>
                    <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                </div>`;
            grid.appendChild(item);
            markDirty();
        });
    }

    // ---------- Editor Section Visibility Toggle (in header)
    function bindEditorVisibleToggle() {
        document.addEventListener('change', e => {
            if (e.target.id === 'editorSectionVisible') {
                const sid = state.activeSection;
                state.sectionVisibility[sid] = e.target.checked;
                const leftToggle = $(`.section-toggle[data-visibility="${sid}"]`);
                if (leftToggle) {
                    leftToggle.classList.toggle('on', e.target.checked);
                    leftToggle.title = e.target.checked ? 'Visible' : 'Hidden';
                }
                syncInlinePreviewVisibility();
                renderHomepagePreview();
                markDirty();
            }
        });
    }

    function syncInlinePreviewVisibility() {
        const previewTargets = {
            hero: '#pvHeroMini',
            numbers: '#pvStatsMini',
            focus: '#pvFocusMini',
            about: '[data-preview-section="about"]',
            events: '[data-preview-section="events"]',
            news: '[data-preview-section="news"]',
            programs: '[data-preview-section="programs"]',
            cta: '[data-preview-section="cta"]',
            partners: '[data-preview-section="partners"]',
            footer: '[data-preview-section="footer"]'
        };
        Object.keys(previewTargets).forEach(function (sectionId) {
            const target = $(previewTargets[sectionId]);
            if (!target) return;
            const isVisible = state.sectionVisibility[sectionId] !== false;
            target.hidden = !isVisible;
            target.setAttribute('aria-hidden', isVisible ? 'false' : 'true');
        });
    }

    // ---------- Hero Overlay Opacity Dual-Control (range + select)
    function bindDualOpacityControl() {
        const range = $('#hero_overlay_range');
        const select = $('#hero_overlay_select');
        if (range) {
            range.addEventListener('input', () => {
                if (select) select.value = range.value;
                applyHeroOpacity(range.value);
            });
        }
        if (select) {
            select.addEventListener('change', () => {
                if (range) range.value = select.value;
                applyHeroOpacity(select.value);
            });
        }
    }

    function applyHeroOpacity(val) {
        const pct = parseInt(val || 60, 10) / 100;
        const side = $('#pvHeroSideImg');
        if (side) side.style.filter = `brightness(${(1 - pct * 0.55).toFixed(2)})`;
        const overlay = $('.pv-hero-overlay-mini');
        if (overlay) overlay.style.background = `linear-gradient(90deg, rgba(255,255,255,${(0.92 - pct * 0.15).toFixed(2)}) 0%, rgba(255,255,255,${(0.25).toFixed(2)}) 62%, rgba(255,255,255,0) 100%)`;
    }

    // ---------- Inline Live Preview Binding: HERO
    function bindInlinePreviewHero() {
        const syncText = (srcField, targetSel, attr='textContent') => {
            const src = document.querySelector(`[data-field="${srcField}"]`);
            if (!src) return;
            src.addEventListener('input', () => {
                $$(targetSel).forEach(t => { t[attr] = src.value || ''; });
            });
        };
        syncText('hero_title_en', '[data-pv="hero_title_en"]');
        syncText('hero_title_id', '[data-pv="hero_title_id"]');
        syncText('hero_subtitle_en', '[data-pv="hero_subtitle_en"]');
        syncText('hero_subtitle_id', '[data-pv="hero_subtitle_id"]');
        syncText('hero_cta1_text_en', '[data-pv="hero_cta1_text_en"]');
        syncText('hero_cta1_text_id', '[data-pv="hero_cta1_text_id"]');
        syncText('hero_cta2_text_en', '[data-pv="hero_cta2_text_en"]');
        syncText('hero_cta2_text_id', '[data-pv="hero_cta2_text_id"]');

        // Tagline badges (3 inputs, pipe-separated preview, uppercase)
        ['hero_tag_1','hero_tag_2','hero_tag_3'].forEach((fld, idx) => {
            const inp = document.querySelector(`[data-field="${fld}"]`);
            const tgt = document.querySelectorAll('[data-pv="hero_badge"]')[idx];
            if (!inp || !tgt) return;
            inp.addEventListener('input', () => {
                tgt.textContent = (inp.value || '').toUpperCase();
                tgt.style.display = inp.value ? '' : 'none';
            });
        });

        // Hero side background image sync
        const checkImgInterval = setInterval(() => {
            const prev = document.getElementById('hero_image_preview');
            const img = prev?.querySelector('img');
            const side = $('#pvHeroSideImg');
            if (prev && side) {
                if (img) {
                    side.style.backgroundImage = `url('${img.src}')`;
                } else if (!side.style.backgroundImage) {
                    side.style.backgroundImage = "url('https://images.unsplash.com/photo-1559757175-5700dde675bc?w=800&h=600&fit=crop')";
                }
            }
        }, 800);

        // MutationObserver on hero_image_preview for reactive change
        setTimeout(() => {
            const prev = document.getElementById('hero_image_preview');
            const side = $('#pvHeroSideImg');
            if (prev && side && 'MutationObserver' in window) {
                const obs = new MutationObserver(() => {
                    const img = prev.querySelector('img');
                    if (img) side.style.backgroundImage = `url('${img.src}')`;
                });
                obs.observe(prev, { childList: true, subtree: true, attributes: true });
            }
        }, 200);
    }

    // ---------- Inline Live Preview: Mini Statistics Cards
    function renderMiniStats() {
        const grid = $('#pvMiniStatsGrid');
        if (!grid) return;
        const cards = $$('.statistic-item').sort((a,b) => {
            const oa = parseInt(a.dataset.statOrder || '999', 10);
            const ob = parseInt(b.dataset.statOrder || '999', 10);
            return oa - ob;
        }).filter(card => card.querySelector('input[type="checkbox"]')?.checked);
        const colorMap = [
            ['bg-blue-50','text-blue-600'],
            ['bg-green-50','text-green-600'],
            ['bg-purple-50','text-purple-600'],
            ['bg-amber-50','text-amber-600']
        ];
        grid.innerHTML = cards.slice(0,4).map((card, i) => {
            const v = card.querySelector('[data-field="stat_value"]')?.textContent || '0';
            const l = card.querySelector('[data-field="stat_label"]')?.textContent || '';
            const suf = card.dataset.statSuffix || '';
            const iconEl = card.querySelector('.stat-icon-sm i');
            const iconClass = iconEl ? iconEl.className : 'bi bi-stars';
            const [bg, col] = colorMap[i % colorMap.length];
            return `<div class="pv-stat-card-mini">
                <div class="pv-stat-icon-mini ${bg} ${col}"><i class="${iconClass}"></i></div>
                <div class="pv-stat-value-mini">${v}${suf ? ' <span style="font-size:0.7em;opacity:.7;">'+suf+'</span>' : ''}</div>
                <div class="pv-stat-label-mini">${l}</div>
            </div>`;
        }).join('');
    }

    // ---------- Inline Live Preview: Mini Focus Cards
    function renderMiniFocus() {
        const grid = $('#pvMiniFocusGrid');
        if (!grid) return;
        const items = $$('.focus-item').filter(item => item.querySelector('input[type="checkbox"]')?.checked);
        grid.innerHTML = items.slice(0,4).map(item => {
            const inp = item.querySelectorAll('input.form-control');
            const name = inp[0]?.value || 'Focus Area';
            const desc = inp[2]?.value || 'Description';
            return `<div class="pv-focus-card-mini">
                <div class="pv-focus-icon-mini"><i class="bi bi-lightbulb"></i></div>
                <div class="pv-focus-title-mini">${name}</div>
                <div class="pv-focus-desc-mini">${desc}</div>
            </div>`;
        }).join('');
    }

    // ---------- Save Draft Button Handler
    function bindSaveDraftBtn() {
        $('#saveDraftBtn')?.addEventListener('click', () => {
            const editors = $$('.section-editor[data-section]');
            const sections = editors.map((editor, index) => {
                const fields = {};
                editor.querySelectorAll('[data-field]').forEach(field => {
                    fields[field.dataset.field] = field.type === 'checkbox' ? (field.checked ? '1' : '0') : field.value;
                });
                return { key: editor.dataset.section, fields, visible: state.sectionVisibility[editor.dataset.section] !== false, order: index };
            });
            const form = document.createElement('form');
            form.method = 'post'; form.action = 'index.php?page=admin/homepage/save';
            form.innerHTML = '<input type="hidden" name="csrf_token"><input type="hidden" name="payload">';
            form.elements.csrf_token.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
            form.elements.payload.value = JSON.stringify({ sections });
            document.body.appendChild(form); form.submit();
            return;
            const dot = $('#saveStatusDot');
            const txt = $('#saveStatusText');
            state.isDirty = false;
            if (dot) { dot.classList.add('saved'); dot.animate(
                [{ transform: 'scale(1)' }, { transform: 'scale(1.6)' }, { transform: 'scale(1)' }],
                { duration: 500, easing: 'ease-out' }); }
            if (txt) txt.textContent = 'Draft saved successfully';
            setTimeout(() => { if (txt) txt.textContent = 'All changes saved'; }, 2500);
        });
    }

    // ---------- Preview Open-in-New-Tab Handler (uses full preview modal)
    function bindPreviewOpenNewTabBtn() {
        $('#previewOpenNewTabBtn')?.addEventListener('click', () => {
            renderHomepagePreview();
            const modal = new bootstrap.Modal('#homepagePreviewModal');
            modal.show();
        });
    }

    // ---------- Media Selector
    function renderMediaGrid(filter='') {
        const grid = $('#mediaGrid');
        if (!grid) return;
        grid.innerHTML = '';
        const q = filter.toLowerCase().trim();
        const items = q ? MEDIA_IMAGES.filter(m => m.name.toLowerCase().includes(q)) : MEDIA_IMAGES;
        items.forEach(m => {
            const el = document.createElement('div');
            el.className = 'media-item' + (state.selectedMediaId === m.id ? ' selected' : '');
            el.dataset.mediaId = m.id;
            el.innerHTML = `
                <img src="${m.url}" alt="${m.name}" loading="lazy">
                <div class="media-item-check"><i class="bi bi-check"></i></div>
                <div class="media-item-name">${m.name}</div>`;
            el.addEventListener('click', () => {
                state.selectedMediaId = m.id;
                $$('.media-item').forEach(x => x.classList.toggle('selected', x.dataset.mediaId == m.id));
                $('#mediaSelectedInfo').textContent = `Selected: ${m.name}`;
                $('#selectMediaBtn').disabled = false;
            });
            grid.appendChild(el);
        });
        if (!items.length) {
            grid.innerHTML = `<div class="text-muted text-center p-4" style="grid-column:1/-1;font-size:0.85rem;">No images found</div>`;
        }
    }

    function bindMediaSelector() {
        document.addEventListener('click', e => {
            if (e.target.closest('.open-media-modal')) {
                const btn = e.target.closest('.open-media-modal');
                state.mediaTargetField = btn.dataset.targetField;
                state.selectedMediaId = null;
                $('#mediaSearchInput').value = '';
                $('#mediaSelectedInfo').textContent = 'No image selected';
                $('#selectMediaBtn').disabled = true;
                renderMediaGrid('');
                const modal = new bootstrap.Modal('#mediaSelectorModal');
                modal.show();
            }
            // Remove image
            if (e.target.closest('.remove-image-btn')) {
                const field = e.target.closest('.remove-image-btn').dataset.targetField;
                const prev = document.getElementById(field + '_preview');
                if (prev) prev.innerHTML = '<div class="text-muted text-center p-4">No image</div>';
                markDirty();
            }
        });

        $('#mediaSearchInput')?.addEventListener('input', e => renderMediaGrid(e.target.value));

        $('#selectMediaBtn')?.addEventListener('click', () => {
            if (!state.selectedMediaId || !state.mediaTargetField) return;
            const img = MEDIA_IMAGES.find(m => m.id == state.selectedMediaId);
            const prev = document.getElementById(state.mediaTargetField + '_preview');
            if (prev && img) prev.innerHTML = `<img src="${img.url}" alt="${img.name}" class="w-100 rounded">`;
            bootstrap.Modal.getInstance('#mediaSelectorModal')?.hide();
            markDirty();
        });
    }

    // Utility: get form field value safely with fallback
    function val(field, fallback='') {
        const el = document.querySelector(`[data-field="${field}"]`);
        if (!el) return fallback;
        if (el.tagName === 'TEXTAREA' || el.tagName === 'INPUT') {
            return el.value || fallback;
        }
        return el.textContent || fallback;
    }

    // Utility: get image src from preview element
    function getImgSrc(field, fallback) {
        const prev = document.getElementById(field + '_preview');
        if (!prev) return fallback;
        const img = prev.querySelector('img');
        return img ? (img.src || fallback) : fallback;
    }

    // ---------- Homepage Preview
    function renderHomepagePreview() {
        const body = $('#homepagePreviewBody');
        if (!body) return;

        // Collect editor values (with sensible fallbacks)
        const aboutTitle = val('about_title_en', 'About Indonesia Neuroscience Institute');
        const aboutShort = val('about_short_en', 'The leading national institution dedicated to advancing neuroscience research, education, and clinical practice in Indonesia.');
        const aboutContent = val('about_content_en', aboutShort);
        const aboutBtnText = val('about_btn_text_en', 'Learn More About Us');
        const aboutBtnUrl  = val('about_btn_url', '/about');
        const aboutImg = getImgSrc('about_image', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800&h=600&fit=crop');
        const heroImg = getImgSrc('hero_image', 'https://images.unsplash.com/photo-1559757175-5700dde675bc?w=800&h=600&fit=crop');

        const ctaTitle = val('cta_title_en', 'Join the Indonesia Neuroscience Institute');
        const ctaDesc = val('cta_desc_en', 'Connect with neuroscience professionals, access scientific programs, and become part of a growing national and international network.');
        const ctaBtnText = val('cta_btn_text_en', 'Become a Member');
        const ctaBtnUrl = val('cta_btn_url', '/membership/join');
        const ctaBtn2Text = val('cta_btn2_text_en', 'Learn More');
        const ctaBtn2Url = val('cta_btn2_url', '/membership');
        const ctaImg = getImgSrc('cta_bg_image', 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=1200&h=600&fit=crop');

        const eventsSectionTitle = val('events_title_en', 'Upcoming Events');
        const newsSectionTitle   = val('news_title_en', 'Latest News');

        const footerOrgName  = val('footer_org_name', 'Indonesia Neuroscience Institute');
        const footerOrgDesc  = val('footer_org_desc', 'The leading national institution dedicated to advancing neuroscience research, education, and clinical practice.');
        const footerAddress  = val('footer_address', 'Gedung Riset Neurosains, Jakarta Pusat 10560');
        const footerEmail    = val('footer_email', 'info@ini.or.id');
        const footerPhone    = val('footer_phone', '+62 21 3456 7890');
        const footerCopy     = val('footer_copyright', '© 2026 Indonesia Neuroscience Institute. All rights reserved.');
        const socialInstagram= val('footer_social_instagram', '#');
        const socialLinkedin = val('footer_social_linkedin', '#');
        const socialYoutube  = val('footer_social_youtube', '#');
        const socialFacebook = val('footer_social_facebook', '#');
        const socialTwitter  = val('footer_social_twitter', '#');

        // Build public HTML
        body.innerHTML = `
        <div class="public-preview">
            <!-- Navbar -->
            <nav class="pv-navbar">
                <a class="pv-logo" href="#">
                    <div class="pv-logo-icon"><i class="bi bi-bezier2"></i></div>
                    <div class="pv-logo-text">
                        <span class="pv-brand">INI</span>
                        <span class="pv-brand-sub">Indonesia Neuroscience Institute</span>
                    </div>
                </a>
                <ul class="pv-nav">
                    <li><a href="#">About</a></li>
                    <li><a href="#">Programs</a></li>
                    <li><a href="#">Research</a></li>
                    <li><a href="#">News</a></li>
                    <li><a href="#">Events</a></li>
                    <li><a href="#">Membership</a></li>
                </ul>
                <a href="#" class="pv-cta-btn">Become a Member</a>
            </nav>

            ${state.sectionVisibility.hero ? `
            <!-- Hero -->
            <section class="pv-hero">
                <div>
                    <span class="pv-hero-tagline">INDONESIA NEUROSCIENCE INSTITUTE</span>
                    <h1 class="pv-hero-title">${$('input[data-field="hero_title_en"]')?.value || 'Advancing Neuroscience for a Healthier Indonesia'}</h1>
                    <p class="pv-hero-subtitle">${$('textarea[data-field="hero_subtitle_en"]')?.value || 'Collaborative research, education, and innovation towards better brain health.'}</p>
                    <div class="pv-hero-actions">
                        <a href="#" class="pv-btn pv-btn-primary">${$('input[data-field="hero_cta1_text_en"]')?.value || 'Become a Member'}</a>
                        <a href="#" class="pv-btn pv-btn-outline-light">${$('input[data-field="hero_cta2_text_en"]')?.value || 'Explore INI'}</a>
                    </div>
                </div>
                <div class="pv-hero-img-wrap">
                    <img src="${heroImg}" alt="INI Hero">
                </div>
            </section>` : ''}

            ${state.sectionVisibility.about ? `
            <!-- About INI -->
            <section class="pv-section">
                <div class="pv-about-grid">
                    <div class="pv-about-img"><img src="${aboutImg}" alt="About INI"></div>
                    <div>
                        <span class="pv-section-label">TENTANG KAMI</span>
                        <h2 class="pv-about-title">${aboutTitle}</h2>
                        <p class="pv-about-text">${aboutShort}</p>
                        <p class="pv-about-text">${aboutContent}</p>
                        <a href="${aboutBtnUrl}" class="pv-btn" style="background:var(--ini-primary-blue); color:#fff;">${aboutBtnText}</a>
                    </div>
                </div>
            </section>` : ''}

            ${state.sectionVisibility.numbers ? `
            <!-- INI in Numbers -->
            <section class="pv-section alt">
                <span class="pv-section-label">INI DALAM ANGKA</span>
                <h2 class="pv-section-title">INI in Numbers</h2>
                <p class="pv-section-subtitle">A snapshot of our impact and growth across Indonesia.</p>
                <div class="pv-stats-grid">
                    ${$$('.statistic-item').map(card=>{
                        const vis = card.querySelector('input[type="checkbox"]')?.checked;
                        if (!vis) return '';
                        const v = card.querySelector('[data-field="stat_value"]')?.textContent || '0';
                        const l = card.querySelector('[data-field="stat_label"]')?.textContent || '';
                        const suf = card.dataset.statSuffix || '';
                        const iconEl = card.querySelector('.stat-icon-sm i');
                        const iconClass = iconEl ? iconEl.className : 'bi bi-stars';
                        return `<div class="pv-stat-card"><div class="pv-stat-icon" style="background:var(--ini-very-light-blue);color:var(--ini-primary-blue);"><i class="${iconClass}"></i></div><div class="pv-stat-value">${v}${suf ? ' <span style="font-size:0.7em;opacity:.75;">'+suf+'</span>' : ''}</div><div class="pv-stat-label">${l}</div></div>`;
                    }).join('')}
                </div>
            </section>` : ''}

            ${state.sectionVisibility.focus ? `
            <!-- Focus Areas -->
            <section class="pv-section">
                <span class="pv-section-label">BIDANG KAMI</span>
                <h2 class="pv-section-title">Our Focus Areas</h2>
                <p class="pv-section-subtitle">Explore the key pillars of INI's research, education, and innovation strategy.</p>
                <div class="pv-focus-grid">
                    ${$$('.focus-item').slice(0,8).map(item=>{
                        const vis = item.querySelector('input[type="checkbox"]')?.checked;
                        if (!vis) return '';
                        const inp = item.querySelectorAll('input.form-control');
                        const name = inp[0]?.value || 'Focus Area';
                        const desc = inp[2]?.value || 'Description';
                        return `<div class="pv-focus-card"><div class="pv-focus-icon"><i class="bi bi-lightbulb"></i></div><div class="pv-focus-title">${name}</div><div class="pv-focus-desc">${desc}</div></div>`;
                    }).join('')}
                </div>
            </section>` : ''}

            ${state.sectionVisibility.events ? `
            <!-- Upcoming Events -->
            <section class="pv-section alt">
                <span class="pv-section-label">ACARA</span>
                <h2 class="pv-section-title">${eventsSectionTitle}</h2>
                <p class="pv-section-subtitle">Join our scientific gatherings, workshops, and conferences throughout the year.</p>
                <div class="pv-events-grid">
                    ${[
                        ['29','MAY','INI Public Lecture Series: The Future of Brain-Computer Interface','Jakarta'],
                        ['12','JUN','Neuroscience in Education Workshop','Universitas Gadjah Mada, Yogyakarta'],
                        ['25','JUL','INI Annual Meeting 2025','Bali, Indonesia']
                    ].map(ev => `<div class="pv-event-card">
                        <div class="pv-event-banner">
                            <div class="pv-event-date-block"><div class="pv-event-day">${ev[0]}</div><div class="pv-event-month">${ev[1]}</div></div>
                            <i class="bi bi-calendar3" style="opacity:.3; color:#fff; font-size:1.4rem;"></i>
                        </div>
                        <div class="pv-event-body">
                            <div class="pv-event-title">${ev[2]}</div>
                            <div class="pv-event-loc"><i class="bi bi-geo-alt"></i> ${ev[3]}</div>
                            <a href="#" class="pv-event-link">View Details &rarr;</a>
                        </div>
                    </div>`).join('')}
                </div>
            </section>` : ''}

            ${state.sectionVisibility.news ? `
            <!-- Latest News -->
            <section class="pv-section">
                <span class="pv-section-label">BERITA</span>
                <h2 class="pv-section-title">${newsSectionTitle}</h2>
                <p class="pv-section-subtitle">Stay updated with INI announcements and research highlights.</p>
                <div class="pv-news-grid">
                    ${[
                        {img:'https://images.unsplash.com/photo-1551076805-e1869033e561?w=600&h=400&fit=crop',t:'New Research Highlights Indonesian Brain Health Initiatives',c:'Research',m:'2 hours ago • By Admin'},
                        {img:'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=600&h=400&fit=crop',t:'National Neuroscience Program 2025 Announced',c:'Programs',m:'5 hours ago • By Budi Santoso'},
                        {img:'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=600&h=400&fit=crop',t:'Breakthrough in Stroke Rehabilitation Research',c:'Research',m:'1 day ago • By Dr. Lina Rahmawati'}
                    ].map(n => `
                    <div class="pv-news-card">
                        <div class="pv-news-img" style="background-image:url('${n.img}')"></div>
                        <div class="pv-news-body">
                            <span class="pv-news-cat">${n.c}</span>
                            <div class="pv-news-title">${n.t}</div>
                            <div class="pv-news-meta">${n.m}</div>
                        </div>
                    </div>`).join('')}
                </div>
            </section>` : ''}

            ${state.sectionVisibility.programs ? `
            <!-- Featured Programs -->
            <section class="pv-section alt">
                <span class="pv-section-label">PROGRAM</span>
                <h2 class="pv-section-title">Featured Programs</h2>
                <p class="pv-section-subtitle">Discover our flagship initiatives driving neuroscience forward.</p>
                <div class="pv-programs-grid">
                    ${$$('.program-item').slice(0,3).map((item,i) => {
                        const img = item.querySelector('img');
                        const inps = item.querySelectorAll('input.form-control, select.form-select');
                        const useId = state.activeLang === 'id';
                        const ttl = (useId && inps[1]?.value) ? inps[1].value : (inps[0]?.value || 'Program Title');
                        const sel = inps[2];
                        const selIdx = sel?.selectedIndex ?? 0;
                        const cats = ['Education','Research','Community'];
                        const cat = sel ? (cats[selIdx] || sel.options[selIdx]?.text || 'Research') : 'Research';
                        const desc = (useId && inps[4]?.value) ? inps[4].value : (inps[3]?.value || 'Program description');
                        const ctaTxt = (useId && inps[6]?.value) ? inps[6].value : (inps[5]?.value || 'Learn More');
                        const ctaUrl = inps[7]?.value || '#';
                        return `<div class="pv-program-card">
                            <div class="pv-program-img" style="background-image:url('${img?.src}')"></div>
                            <div class="pv-program-body">
                                <span class="pv-program-cat">${cat}</span>
                                <div class="pv-program-title">${ttl}</div>
                                <div class="pv-program-desc">${desc}</div>
                                <a href="${ctaUrl}" class="pv-program-cta">${ctaTxt} <i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>`;
                    }).join('')}
                </div>
            </section>` : ''}

            ${state.sectionVisibility.cta ? `
            <!-- Membership CTA -->
            <section class="pv-section">
                <div class="pv-member-cta" style="background-image:linear-gradient(135deg,rgba(11,58,130,0.92),rgba(21,101,192,0.88)),url('${ctaImg}');">
                    <div class="pv-member-cta-inner">
                        <h2 class="pv-member-title">${ctaTitle}</h2>
                        <p class="pv-member-desc">${ctaDesc}</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a class="pv-btn pv-btn-primary" href="${ctaBtnUrl}">${ctaBtnText}</a>
                            <a class="pv-btn pv-btn-outline-light" href="${ctaBtn2Url}">${ctaBtn2Text}</a>
                        </div>
                    </div>
                </div>
            </section>` : ''}

            ${state.sectionVisibility.partners ? `
            <!-- Partners -->
            <section class="pv-section alt">
                <span class="pv-section-label">MITRA KAMI</span>
                <h2 class="pv-section-title">Our Partners</h2>
                <p class="pv-section-subtitle">Collaborating with leading institutions nationally and worldwide.</p>
                <div class="pv-partners-grid">
                    ${$$('.partner-item').map(item => {
                        const vis = item.querySelector('input[type="checkbox"]')?.checked;
                        if (!vis) return '';
                        const nameEl = item.querySelector('.partner-name-mini');
                        const name = nameEl ? (nameEl.value || nameEl.textContent || 'Partner') : 'Partner';
                        const catSel = item.querySelector('.partner-cat-select');
                        const cat = catSel ? (catSel.options[catSel.selectedIndex]?.text || '') : (item.querySelector('.partner-cat-mini')?.textContent || '');
                        const urlEl = item.querySelector('.partner-url-mini');
                        const url = urlEl?.value || '#';
                        const logoWrap = item.querySelector('.partner-logo-wrap');
                        const logoImg = logoWrap?.querySelector('img');
                        const ph = item.querySelector('.partner-logo-placeholder');
                        let logoHtml;
                        if (logoImg) {
                            logoHtml = `<img src="${logoImg.src}" alt="${name}" style="max-height:60px; max-width:100%; object-fit:contain;">`;
                        } else if (ph) {
                            const bg = ph.style.background || '';
                            const col = ph.style.color || '';
                            const txt = ph.textContent?.trim() || name.slice(0,3).toUpperCase();
                            logoHtml = `<div style="height:60px; width:100%; display:flex; align-items:center; justify-content:center; ${bg} ${col}; font-weight:700; border-radius:0.5rem;">${txt}</div>`;
                        } else {
                            logoHtml = `<div style="height:60px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; color:#475569; font-weight:700; border-radius:0.5rem;">${name.slice(0,3).toUpperCase()}</div>`;
                        }
                        return `<a href="${url}" class="pv-partner-logo d-flex align-items-center justify-content-center p-2 text-decoration-none" title="${name}${cat ? ' — '+cat : ''}" target="_blank" rel="noopener">${logoHtml}</a>`;
                    }).join('')}
                </div>
            </section>` : ''}

            ${state.sectionVisibility.footer ? `
            <!-- Footer -->
            <footer class="pv-footer">
                <div class="pv-footer-grid">
                    <div>
                        <div class="pv-footer-brand">
                            <div class="pv-footer-brand-icon"><i class="bi bi-bezier2"></i></div>
                            <span class="pv-footer-brand-text">${footerOrgName.split(' ').map(w=>w[0]).filter(c=>/[A-Z]/.test(c)).slice(0,3).join('') || 'INI'}</span>
                        </div>
                        <div class="pv-footer-desc">${footerOrgDesc}</div>
                        <div class="pv-footer-contact">
                            <p><i class="bi bi-geo-alt"></i> ${footerAddress}</p>
                            <p><i class="bi bi-envelope"></i> ${footerEmail}</p>
                            <p><i class="bi bi-telephone"></i> ${footerPhone}</p>
                        </div>
                        <div class="pv-footer-socials">
                            <a href="${socialInstagram}" class="pv-social"><i class="bi bi-instagram"></i></a>
                            <a href="${socialLinkedin}" class="pv-social"><i class="bi bi-linkedin"></i></a>
                            <a href="${socialYoutube}" class="pv-social"><i class="bi bi-youtube"></i></a>
                            <a href="${socialFacebook}" class="pv-social"><i class="bi bi-facebook"></i></a>
                            <a href="${socialTwitter}" class="pv-social"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                    <div>
                        <h5>Explore</h5>
                        <ul class="pv-footer-links">
                            <li><a href="#">About INI</a></li><li><a href="#">Programs</a></li><li><a href="#">Research</a></li><li><a href="#">News & Events</a></li><li><a href="#">Membership</a></li><li><a href="#">Contact Us</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5>Programs</h5>
                        <ul class="pv-footer-links">
                            <li><a href="#">Young Scientist</a></li><li><a href="#">Brain Health Campaign</a></li><li><a href="#">Annual Conference</a></li><li><a href="#">Research Grants</a></li><li><a href="#">Fellowship</a></li>
                        </ul>
                    </div>
                    <div>
                        <h5>Legal</h5>
                        <ul class="pv-footer-links">
                            <li><a href="#">Privacy Policy</a></li><li><a href="#">Terms of Service</a></li><li><a href="#">Cookie Policy</a></li><li><a href="#">Accessibility</a></li>
                        </ul>
                    </div>
                </div>
                <div class="pv-footer-bottom">${footerCopy}</div>
            </footer>` : ''}
        </div>`;
    }

    function bindPreview() {
        $('#previewHomepageBtn')?.addEventListener('click', () => {
            renderHomepagePreview();
            const modal = new bootstrap.Modal('#homepagePreviewModal');
            modal.show();
        });
    }

    // ---------- Save / Discard State
    function markDirty() {
        if (state.isDirty) return;
        state.isDirty = true;
        const dot = $('#saveStatusDot');
        const txt = $('#saveStatusText');
        if (dot) dot.classList.remove('saved');
        if (txt) txt.textContent = 'Changes are not saved';
    }

    function bindSaveActions() {
        // Mark dirty on any form change + re-render mini preview components
        document.addEventListener('input', () => {
            markDirty();
            try { renderMiniStats(); } catch(e){}
            try { renderMiniFocus(); } catch(e){}
        });
        document.addEventListener('change', () => {
            markDirty();
            try { renderMiniStats(); } catch(e){}
            try { renderMiniFocus(); } catch(e){}
        });

        const persist = () => {
            const editors = $$('.section-editor[data-section]');
            const sections = editors.map((editor, index) => {
                const fields = {};
                editor.querySelectorAll('[data-field]').forEach(field => {
                    fields[field.dataset.field] = field.type === 'checkbox' ? (field.checked ? '1' : '0') : field.value;
                });
                const key = editor.dataset.section;
                return { key, fields, visible: state.sectionVisibility[key] !== false, order: index };
            });
            const form = document.createElement('form');
            form.method = 'post';
            form.action = 'index.php?page=admin/homepage/save';
            const csrf = document.createElement('input');
            csrf.type = 'hidden'; csrf.name = 'csrf_token'; csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const payload = document.createElement('input');
            payload.type = 'hidden'; payload.name = 'payload';
            payload.value = JSON.stringify({ sections });
            form.appendChild(csrf); form.appendChild(payload);
            document.body.appendChild(form); form.submit();
        };

        const doSave = () => {
            persist();
            state.isDirty = false;
            const dot = $('#saveStatusDot');
            const txt = $('#saveStatusText');
            if (dot) dot.classList.add('saved');
            if (txt) txt.textContent = 'All changes saved';
            if (dot) dot.animate(
                [{ transform: 'scale(1)' }, { transform: 'scale(1.6)' }, { transform: 'scale(1)' }],
                { duration: 500, easing: 'ease-out' }
            );
        };

        $('#saveChangesBtn')?.addEventListener('click', doSave);
        $('#saveChangesHeaderBtn')?.addEventListener('click', doSave);

        $('#discardChangesBtn')?.addEventListener('click', () => {
            if (!state.isDirty) {
                alert('No changes to discard.');
                return;
            }
            if (confirm('Discard all unsaved changes? This will reload the page.')) {
                window.location.reload();
            }
        });
    }

    // ---------- Init
    document.addEventListener('DOMContentLoaded', () => {
        renderSectionsList();
        selectSection(state.activeSection);
        bindLangTabs();
        bindRepeatables();
        bindMediaSelector();
        bindPreview();
        bindSaveActions();
        bindEditorVisibleToggle();
        bindDualOpacityControl();
        bindInlinePreviewHero();
        bindSaveDraftBtn();
        bindPreviewOpenNewTabBtn();
        syncInlinePreviewVisibility();
        try { applyHeroOpacity(60); } catch(e){}
        try { renderMiniStats(); } catch(e){}
        try { renderMiniFocus(); } catch(e){}
        const dot = $('#saveStatusDot');
        if (dot) dot.classList.add('saved');
    });

    // ---------- Unsaved changes warning
    window.addEventListener('beforeunload', (e) => {
        if (state.isDirty) {
            e.preventDefault();
            e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
            return e.returnValue;
        }
    });

})();
