<?php
// Per-page asset injection (valid HTML position: CSS in <head>, JS before </body>)
$extra_css = ['/assets/css/homepage-builder.css'];
$extra_js  = ['/assets/js/homepage-builder.js'];
?>
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="admin-content">
        <div class="dashboard-container">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1 class="page-title">Homepage Builder</h1>
                    <p class="page-subtitle">Manage and customize the content of INI's public homepage. Drag to reorder sections, edit content, and publish your changes.</p>
                </div>
                <div class="header-actions d-flex gap-2 align-items-center">
                    <div class="last-updated-badge">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>
                            <div>Last updated by <strong>Admin</strong></div>
                            <div style="font-size: 0.65rem;">2 hours ago</div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" id="saveDraftBtn" style="font-size: 0.8rem;">
                        <i class="bi bi-file-earmark-text me-1"></i> Save Draft
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" id="previewHomepageBtn" style="font-size: 0.8rem;">
                        <i class="bi bi-eye me-1"></i> Preview
                    </button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" id="saveChangesHeaderBtn" style="font-size: 0.8rem;">
                        <i class="bi bi-cloud-upload me-1"></i> Publish Update
                    </button>
                </div>
            </div>

            <!-- Builder Layout -->
            <div class="builder-layout">
                <!-- LEFT PANEL: Homepage Sections -->
                <div class="builder-left">
                    <div class="ini-card h-100">
                        <div class="ini-card-header">
                            <div>
                                <h2 class="ini-card-title">Homepage Sections</h2>
                                <div class="text-muted" style="font-size: 0.75rem; margin-top: 2px;">Drag and drop to reorder sections. Click on a section to edit its content.</div>
                            </div>
                        </div>
                        <div class="sections-list" id="sectionsList">
                            <!-- Section Items will be populated via JS but static rendered first -->
                        </div>
                    </div>
                </div>

                <!-- MIDDLE PANEL: Section Editor -->
                <div class="builder-middle">
                    <div class="ini-card h-100 d-flex flex-column" style="min-height: 0;">
                        <!-- Editor Header (with Visible Toggle) -->
                        <div class="ini-card-header border-bottom pb-3 mb-3" style="margin-bottom: 1rem; padding-bottom: 1rem;">
                            <div class="editor-header-row">
                                <div class="editor-header-info">
                                    <h2 class="ini-card-title" id="editorTitle">Edit Hero Banner</h2>
                                    <div class="text-muted" id="editorSubtitle" style="font-size: 0.75rem;">Update the hero section that appears at the top of the homepage.</div>
                                </div>
                                <div class="editor-header-actions">
                                    <label class="form-check form-switch section-visible-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="editorSectionVisible" checked>
                                        Section Visible
                                    </label>
                                    <button type="button" class="editor-expand-btn" title="Expand options"><i class="bi bi-chevron-up"></i></button>
                                    <button type="button" class="editor-expand-btn" title="More"><i class="bi bi-chevron-down"></i></button>
                                </div>
                            </div>
                        </div>

                        <!-- Editor Scrollable Body -->
                        <div class="editor-body" id="editorBody">

                            <!-- ===================================== -->
                            <!-- SECTION 1: HERO EDITOR               -->
                            <!-- ===================================== -->
                            <div class="section-editor" data-section="hero">
                                <!-- Language Tabs -->
                                <div class="lang-tabs mb-4">
                                    <button type="button" class="lang-tab active" data-lang="en">English (EN)</button>
                                    <button type="button" class="lang-tab" data-lang="id">Bahasa Indonesia (ID)</button>
                                </div>

                                <div class="editor-form">
                                    <div class="form-group">
                                        <label class="form-label">Headline <span class="text-danger">*</span></label>
                                        <div class="lang-field" data-lang="en">
                                            <input type="text" class="form-control form-control-sm" data-field="hero_title_en" value="Advancing Neuroscience for a Healthier Indonesia">
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <input type="text" class="form-control form-control-sm" data-field="hero_title_id" value="Memajukan Neurosains untuk Indonesia yang Lebih Sehat">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Subheadline <span class="text-danger">*</span></label>
                                        <div class="lang-field" data-lang="en">
                                            <textarea class="form-control form-control-sm" rows="2" data-field="hero_subtitle_en">Collaborative research, education, and innovation towards better brain health for all.</textarea>
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <textarea class="form-control form-control-sm" rows="2" data-field="hero_subtitle_id">Riset kolaboratif, edukasi, dan inovasi untuk kesehatan otak yang lebih baik bagi semua.</textarea>
                                        </div>
                                        <div class="hero-subtitle-desc">Update the hero section that appears at the top of the homepage.</div>
                                    </div>

                                    <div class="form-group mb-2">
                                        <label class="form-label">Primary Button</label>
                                        <div class="cta-link-row">
                                            <div>
                                                <label class="form-label mb-1" style="font-size: 0.72rem;">Text <span class="text-danger">*</span></label>
                                                <div class="lang-field" data-lang="en">
                                                    <input type="text" class="form-control form-control-sm" data-field="hero_cta1_text_en" value="Learn More">
                                                </div>
                                                <div class="lang-field d-none" data-lang="id">
                                                    <input type="text" class="form-control form-control-sm" data-field="hero_cta1_text_id" value="Pelajari Selengkapnya">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label mb-1" style="font-size: 0.72rem;">Link <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-sm" data-field="hero_cta1_url">
                                                    <option value="/about" selected>About Us</option>
                                                    <option value="/programs">Programs</option>
                                                    <option value="/membership/join">Membership</option>
                                                    <option value="/research">Research</option>
                                                    <option value="/contact">Contact</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Secondary Button</label>
                                        <div class="cta-link-row">
                                            <div>
                                                <label class="form-label mb-1" style="font-size: 0.72rem;">Text <span class="text-danger">*</span></label>
                                                <div class="lang-field" data-lang="en">
                                                    <input type="text" class="form-control form-control-sm" data-field="hero_cta2_text_en" value="Our Programs">
                                                </div>
                                                <div class="lang-field d-none" data-lang="id">
                                                    <input type="text" class="form-control form-control-sm" data-field="hero_cta2_text_id" value="Program Kami">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label mb-1" style="font-size: 0.72rem;">Link <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-sm" data-field="hero_cta2_url">
                                                    <option value="/about">About Us</option>
                                                    <option value="/programs" selected>Programs</option>
                                                    <option value="/membership/join">Membership</option>
                                                    <option value="/research">Research</option>
                                                    <option value="/events">Events</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Hero Background Image <span class="text-danger">*</span></label>
                                        <div class="row g-3">
                                            <div class="col-md-5">
                                                <div class="image-picker" data-target="hero_image">
                                                    <div class="image-preview" id="hero_image_preview">
                                                        <img src="https://images.unsplash.com/photo-1559757175-5700dde675bc?w=600&h=350&fit=crop" alt="Hero Preview" class="w-100 rounded">
                                                    </div>
                                                </div>
                                                <div class="image-meta-row">
                                                    <div>
                                                        <span class="image-meta-name" id="hero_image_name">hero-banner.jpg</span>
                                                        <div style="margin-top: 2px;" id="hero_image_size">1920 × 1080 · 1.2 MB</div>
                                                    </div>
                                                    <div class="image-meta-actions">
                                                        <button type="button" class="remove-image-icon remove-image-btn" data-target-field="hero_image" title="Remove image"><i class="bi bi-trash3"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-7 d-flex flex-column justify-content-center">
                                                <div class="p-3 text-center rounded border border-dashed" style="border-style: dashed !important; border-color: var(--ini-light-blue); background: #fff; cursor: pointer;" id="hero_drop_zone">
                                                    <div style="font-size: 1.4rem; color: var(--ini-primary-blue); margin-bottom: 6px;">
                                                        <i class="bi bi-cloud-upload-fill"></i>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 open-media-modal mb-2" data-target-field="hero_image" style="font-size: 0.75rem;">
                                                        <i class="bi bi-image me-1"></i> Change Image
                                                    </button>
                                                    <div style="font-size: 0.68rem; color: var(--ini-secondary-gray); line-height: 1.4;">
                                                        Drop a file here or click to upload<br>
                                                        Recommended: 1920 × 1080 (JPG, PNG)<br>
                                                        Max size: 5 MB
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Overlay Opacity</label>
                                        <div class="opacity-slider-wrap">
                                            <input type="range" class="form-range" id="hero_overlay_range" min="0" max="100" value="60" data-field="hero_overlay_opacity">
                                            <select class="form-select form-select-sm opacity-value-select" id="hero_overlay_select">
                                                <option value="0">0%</option>
                                                <option value="20">20%</option>
                                                <option value="40">40%</option>
                                                <option value="50">50%</option>
                                                <option value="60" selected>60%</option>
                                                <option value="70">70%</option>
                                                <option value="80">80%</option>
                                                <option value="90">90%</option>
                                                <option value="100">100%</option>
                                            </select>
                                        </div>
                                        <div class="hero-subtitle-desc">Adjust the overlay to ensure text is readable over the background image.</div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Tagline / Badges</label>
                                        <div class="tagline-badges-wrap">
                                            <input type="text" class="tagline-input" data-field="hero_tag_1" placeholder="Tag 1" value="People">
                                            <span class="tagline-sep">|</span>
                                            <input type="text" class="tagline-input" data-field="hero_tag_2" placeholder="Tag 2" value="Science">
                                            <span class="tagline-sep">|</span>
                                            <input type="text" class="tagline-input" data-field="hero_tag_3" placeholder="Tag 3" value="A Brighter Tomorrow">
                                        </div>
                                        <div class="tagline-hint">These badges appear at the top of the hero section.</div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 2: ABOUT INI EDITOR          -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="about">
                                <div class="lang-tabs mb-3">
                                    <button type="button" class="lang-tab active" data-lang="en">EN</button>
                                    <button type="button" class="lang-tab" data-lang="id">ID</button>
                                </div>

                                <div class="editor-form">
                                    <div class="form-group">
                                        <label class="form-label">Title <span class="text-danger">*</span></label>
                                        <div class="lang-field" data-lang="en">
                                            <input type="text" class="form-control form-control-sm" data-field="about_title_en" value="About Indonesia Neuroscience Institute">
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <input type="text" class="form-control form-control-sm" data-field="about_title_id" value="Tentang Indonesia Neuroscience Institute">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Short Description</label>
                                        <div class="lang-field" data-lang="en">
                                            <textarea class="form-control form-control-sm" rows="2" data-field="about_short_en">The leading national institution dedicated to advancing neuroscience research, education, and clinical practice in Indonesia.</textarea>
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <textarea class="form-control form-control-sm" rows="2" data-field="about_short_id">Lembaga nasional terdepan yang didedikasikan untuk memajukan riset, edukasi, dan praktik klinis neurosains di Indonesia.</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Content</label>
                                        <div class="lang-field" data-lang="en">
                                            <textarea class="form-control form-control-sm" rows="5" data-field="about_content_en">Established in 2018, the Indonesia Neuroscience Institute (INI) brings together researchers, clinicians, educators, and policymakers from across the archipelago. Our mission is to foster excellence in neuroscience through interdisciplinary collaboration, innovative research programs, and community engagement. We work with leading universities, hospitals, and international partners to translate scientific discoveries into tangible benefits for public health and clinical practice. Through our programs, we aim to build Indonesia's capacity in neuroscience research, develop the next generation of neuroscientists, and improve outcomes for individuals affected by neurological disorders.</textarea>
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <textarea class="form-control form-control-sm" rows="5" data-field="about_content_id">Didirikan pada tahun 2018, Indonesia Neuroscience Institute (INI) mempertemukan peneliti, klinisi, pendidik, dan pembuat kebijakan dari seluruh nusantara. Misi kami adalah mendorong keunggulan dalam neurosains melalui kolaborasi interdisipliner, program riset inovatif, dan keterlibatan komunitas. Kami bekerja sama dengan universitas terkemuka, rumah sakit, dan mitra internasional untuk menerjemahkan penemuan ilmiah menjadi manfaat nyata bagi kesehatan masyarakat dan praktik klinis. Melalui program kami, kami bertujuan membangun kapasitas Indonesia dalam riset neurosains, mengembangkan generasi neurosaintis berikutnya, dan meningkatkan hasil bagi individu yang terdampak oleh gangguan neurologis.</textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">About Image</label>
                                        <div class="image-picker" data-target="about_image">
                                            <div class="image-preview" id="about_image_preview">
                                                <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=600&h=400&fit=crop" alt="About Preview" class="w-100 rounded">
                                            </div>
                                            <div class="mt-2 d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 open-media-modal" data-target-field="about_image" style="font-size: 0.75rem;">
                                                    <i class="bi bi-image me-1"></i> Change Image
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Button Text</label>
                                            <div class="lang-field" data-lang="en">
                                                <input type="text" class="form-control form-control-sm" data-field="about_btn_text_en" value="Learn More About Us">
                                            </div>
                                            <div class="lang-field d-none" data-lang="id">
                                                <input type="text" class="form-control form-control-sm" data-field="about_btn_text_id" value="Pelajari Lebih Lanjut">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Button URL</label>
                                            <input type="text" class="form-control form-control-sm" data-field="about_btn_url" value="/about">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 3: INI IN NUMBERS EDITOR     -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="numbers">
                                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="h6 mb-0 fw-semibold" style="color: var(--ini-primary-navy); font-size: 0.9rem;">
                                        <i class="bi bi-bar-chart-line text-primary me-1"></i> Statistics Items
                                    </h3>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="addStatisticBtn" style="font-size: 0.75rem;">
                                        <i class="bi bi-plus-circle me-1"></i> Add Statistic
                                    </button>
                                </div>

                                <div class="statistics-grid" id="statisticsGrid">
                                    <!-- Statistic Items -->
                                    <div class="ini-card statistic-item" data-stat-id="1" data-stat-order="1" data-stat-suffix="">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="stat-drag-handle"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="stat-icon-sm bg-blue-50 text-blue-600">
                                                    <i class="bi bi-people-fill"></i>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-xs p-1 text-primary edit-stat-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-stat-btn" title="Remove"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                        <div class="stat-value-sm" data-field="stat_value">2,847</div>
                                        <div class="stat-label-sm text-muted" data-field="stat_label">Total Members</div>
                                        <div class="stat-visibility-row mt-2">
                                            <label class="form-check form-switch mb-0" style="font-size: 0.75rem;">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked> Visible
                                            </label>
                                        </div>
                                    </div>

                                    <div class="ini-card statistic-item" data-stat-id="2" data-stat-order="2" data-stat-suffix="">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="stat-drag-handle"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="stat-icon-sm bg-green-50 text-green-600">
                                                    <i class="bi bi-person-check-fill"></i>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-xs p-1 text-primary edit-stat-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-stat-btn" title="Remove"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                        <div class="stat-value-sm" data-field="stat_value">2,341</div>
                                        <div class="stat-label-sm text-muted" data-field="stat_label">Active Members</div>
                                        <div class="stat-visibility-row mt-2">
                                            <label class="form-check form-switch mb-0" style="font-size: 0.75rem;">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked> Visible
                                            </label>
                                        </div>
                                    </div>

                                    <div class="ini-card statistic-item" data-stat-id="3" data-stat-order="3" data-stat-suffix="">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="stat-drag-handle"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="stat-icon-sm bg-purple-50 text-purple-600">
                                                    <i class="bi bi-journal-text"></i>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-xs p-1 text-primary edit-stat-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-stat-btn" title="Remove"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                        <div class="stat-value-sm" data-field="stat_value">56</div>
                                        <div class="stat-label-sm text-muted" data-field="stat_label">Published Pages</div>
                                        <div class="stat-visibility-row mt-2">
                                            <label class="form-check form-switch mb-0" style="font-size: 0.75rem;">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked> Visible
                                            </label>
                                        </div>
                                    </div>

                                    <div class="ini-card statistic-item" data-stat-id="4" data-stat-order="4" data-stat-suffix="">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="stat-drag-handle"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="stat-icon-sm bg-amber-50 text-amber-600">
                                                    <i class="bi bi-calendar-event-fill"></i>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-xs p-1 text-primary edit-stat-btn" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-stat-btn" title="Remove"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                        <div class="stat-value-sm" data-field="stat_value">8</div>
                                        <div class="stat-label-sm text-muted" data-field="stat_label">Upcoming Events</div>
                                        <div class="stat-visibility-row mt-2">
                                            <label class="form-check form-switch mb-0" style="font-size: 0.75rem;">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked> Visible
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 4: FOCUS AREAS EDITOR        -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="focus">
                                <div class="lang-tabs mb-3">
                                    <button type="button" class="lang-tab active" data-lang="en">EN</button>
                                    <button type="button" class="lang-tab" data-lang="id">ID</button>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <h3 class="h6 mb-0 fw-semibold" style="color: var(--ini-primary-navy); font-size: 0.9rem;">
                                        <i class="bi bi-diagram-3 text-primary me-1"></i> Focus Area Items
                                    </h3>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="addFocusBtn" style="font-size: 0.75rem;">
                                        <i class="bi bi-plus-circle me-1"></i> Add Focus Area
                                    </button>
                                </div>

                                <div class="focus-items-list" id="focusItemsList">
                                    <div class="ini-card focus-item mb-2" data-focus-id="1">
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div class="d-flex gap-2 align-items-start flex-grow-1" style="min-width: 0;">
                                                <span class="stat-drag-handle mt-1"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Name EN</label>
                                                            <input type="text" class="form-control form-control-sm" data-field="focus_name_en" value="Research">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Name ID</label>
                                                            <input type="text" class="form-control form-control-sm" data-field="focus_name_id" value="Riset">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label>
                                                            <input type="text" class="form-control form-control-sm" data-field="focus_desc_en" value="Advancing brain science through collaboration">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label>
                                                            <input type="text" class="form-control form-control-sm" data-field="focus_desc_id" value="Memajukan ilmu otak melalui kolaborasi">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1 align-items-center">
                                                <label class="form-check form-switch mb-0 me-2">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-focus-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ini-card focus-item mb-2" data-focus-id="2">
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div class="d-flex gap-2 align-items-start flex-grow-1" style="min-width: 0;">
                                                <span class="stat-drag-handle mt-1"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="row g-2">
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name EN</label><input type="text" class="form-control form-control-sm" value="Education"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name ID</label><input type="text" class="form-control form-control-sm" value="Edukasi"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label><input type="text" class="form-control form-control-sm" value="Building the next generation of neuroscientists"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label><input type="text" class="form-control form-control-sm" value="Membangun generasi neurosaintis berikutnya"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1 align-items-center">
                                                <label class="form-check form-switch mb-0 me-2"><input class="form-check-input form-check-input-sm" type="checkbox" checked></label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-focus-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ini-card focus-item mb-2" data-focus-id="3">
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div class="d-flex gap-2 align-items-start flex-grow-1" style="min-width: 0;">
                                                <span class="stat-drag-handle mt-1"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="row g-2">
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name EN</label><input type="text" class="form-control form-control-sm" value="Clinical Innovation"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name ID</label><input type="text" class="form-control form-control-sm" value="Inovasi Klinis"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label><input type="text" class="form-control form-control-sm" value="Translating research into real-world impact"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label><input type="text" class="form-control form-control-sm" value="Menerjemahkan riset ke dalam dampak nyata"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1 align-items-center">
                                                <label class="form-check form-switch mb-0 me-2"><input class="form-check-input form-check-input-sm" type="checkbox" checked></label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-focus-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ini-card focus-item mb-2" data-focus-id="4">
                                        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                            <div class="d-flex gap-2 align-items-start flex-grow-1" style="min-width: 0;">
                                                <span class="stat-drag-handle mt-1"><i class="bi bi-grip-vertical text-muted"></i></span>
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="row g-2">
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name EN</label><input type="text" class="form-control form-control-sm" value="Community"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Name ID</label><input type="text" class="form-control form-control-sm" value="Komunitas"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label><input type="text" class="form-control form-control-sm" value="A healthier Indonesia through wider awareness"></div>
                                                        <div class="col-md-6"><label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label><input type="text" class="form-control form-control-sm" value="Indonesia yang lebih sehat melalui kesadaran luas"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-1 align-items-center">
                                                <label class="form-check form-switch mb-0 me-2"><input class="form-check-input form-check-input-sm" type="checkbox" checked></label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-focus-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 5: UPCOMING EVENTS EDITOR    -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="events">
                                <div class="lang-tabs mb-3">
                                    <button type="button" class="lang-tab active" data-lang="en">EN</button>
                                    <button type="button" class="lang-tab" data-lang="id">ID</button>
                                </div>

                                <div class="editor-form">
                                    <div class="form-group">
                                        <label class="form-label">Section Title</label>
                                        <div class="lang-field" data-lang="en">
                                            <input type="text" class="form-control form-control-sm" data-field="events_title_en" value="Upcoming Events">
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <input type="text" class="form-control form-control-sm" data-field="events_title_id" value="Acara Mendatang">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Number of Events</label>
                                            <select class="form-select form-select-sm">
                                                <option>3</option>
                                                <option selected>4</option>
                                                <option>5</option>
                                                <option>6</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Display Style</label>
                                            <select class="form-select form-select-sm">
                                                <option selected>Cards</option>
                                                <option>Grid</option>
                                                <option>List</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label mb-0" style="font-size: 0.85rem;">Events Preview</label>
                                            <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.75rem;">
                                                <i class="bi bi-calendar-plus me-1"></i> Manage Events
                                            </a>
                                        </div>
                                        <div class="events-preview-list">
                                            <div class="event-preview-item">
                                                <div class="event-date-mini">
                                                    <div class="event-day-mini">29</div>
                                                    <div class="event-month-mini">MAY</div>
                                                </div>
                                                <div class="event-info-mini flex-grow-1" style="min-width: 0;">
                                                    <div class="event-title-mini text-truncate">INI Public Lecture Series: The Future of Brain-Computer Interface</div>
                                                    <div class="event-loc-mini text-muted"><i class="bi bi-geo-alt"></i> Jakarta</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                            </div>

                                            <div class="event-preview-item">
                                                <div class="event-date-mini">
                                                    <div class="event-day-mini">12</div>
                                                    <div class="event-month-mini">JUN</div>
                                                </div>
                                                <div class="event-info-mini flex-grow-1" style="min-width: 0;">
                                                    <div class="event-title-mini text-truncate">Neuroscience in Education Workshop</div>
                                                    <div class="event-loc-mini text-muted"><i class="bi bi-geo-alt"></i> Universitas Gadjah Mada, Yogyakarta</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                            </div>

                                            <div class="event-preview-item">
                                                <div class="event-date-mini">
                                                    <div class="event-day-mini">25</div>
                                                    <div class="event-month-mini">JUL</div>
                                                </div>
                                                <div class="event-info-mini flex-grow-1" style="min-width: 0;">
                                                    <div class="event-title-mini text-truncate">INI Annual Meeting 2025</div>
                                                    <div class="event-loc-mini text-muted"><i class="bi bi-geo-alt"></i> Bali, Indonesia</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                            </div>

                                            <div class="event-preview-item">
                                                <div class="event-date-mini">
                                                    <div class="event-day-mini">14</div>
                                                    <div class="event-month-mini">AUG</div>
                                                </div>
                                                <div class="event-info-mini flex-grow-1" style="min-width: 0;">
                                                    <div class="event-title-mini text-truncate">Young Neuroscientist Forum</div>
                                                    <div class="event-loc-mini text-muted"><i class="bi bi-geo-alt"></i> Bandung</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 6: LATEST NEWS EDITOR        -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="news">
                                <div class="lang-tabs mb-3">
                                    <button type="button" class="lang-tab active" data-lang="en">EN</button>
                                    <button type="button" class="lang-tab" data-lang="id">ID</button>
                                </div>

                                <div class="editor-form">
                                    <div class="form-group">
                                        <label class="form-label">Section Title</label>
                                        <div class="lang-field" data-lang="en">
                                            <input type="text" class="form-control form-control-sm" value="Latest News" data-field="news_title_en">
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <input type="text" class="form-control form-control-sm" value="Berita Terbaru" data-field="news_title_id">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Number of Posts</label>
                                            <select class="form-select form-select-sm">
                                                <option>3</option>
                                                <option selected>4</option>
                                                <option>6</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Content Source</label>
                                            <select class="form-select form-select-sm">
                                                <option selected>Latest News</option>
                                                <option>Featured Only</option>
                                                <option>Editor's Picks</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.85rem;">Featured Posts Selection</label>
                                    </div>
                                    <div class="news-preview-list">
                                        <div class="news-preview-item ini-card p-2 mb-2">
                                            <div class="d-flex gap-2 align-items-center">
                                                <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=100&h=100&fit=crop" class="news-thumb-mini rounded" alt="">
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="news-title-mini fw-semibold text-truncate" style="font-size: 0.85rem;">New Research Highlights Indonesian Brain Health Initiatives</div>
                                                    <div class="news-meta-mini text-muted" style="font-size: 0.7rem;">2 hours ago &bull; By Admin</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="news-preview-item ini-card p-2 mb-2">
                                            <div class="d-flex gap-2 align-items-center">
                                                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=100&h=100&fit=crop" class="news-thumb-mini rounded" alt="">
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="news-title-mini fw-semibold text-truncate" style="font-size: 0.85rem;">National Neuroscience Program 2025</div>
                                                    <div class="news-meta-mini text-muted" style="font-size: 0.7rem;">5 hours ago &bull; By Budi Santoso</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="news-preview-item ini-card p-2 mb-2">
                                            <div class="d-flex gap-2 align-items-center">
                                                <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=100&h=100&fit=crop" class="news-thumb-mini rounded" alt="">
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="news-title-mini fw-semibold text-truncate" style="font-size: 0.85rem;">Breakthrough in Stroke Rehabilitation Research</div>
                                                    <div class="news-meta-mini text-muted" style="font-size: 0.7rem;">1 day ago &bull; By Dr. Lina Rahmawati</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox">
                                                </label>
                                            </div>
                                        </div>

                                        <div class="news-preview-item ini-card p-2 mb-2">
                                            <div class="d-flex gap-2 align-items-center">
                                                <img src="https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=100&h=100&fit=crop" class="news-thumb-mini rounded" alt="">
                                                <div class="flex-grow-1" style="min-width: 0;">
                                                    <div class="news-title-mini fw-semibold text-truncate" style="font-size: 0.85rem;">INI Partners with WHO on Mental Health Campaign</div>
                                                    <div class="news-meta-mini text-muted" style="font-size: 0.7rem;">2 days ago &bull; By Admin</div>
                                                </div>
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox">
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 7: FEATURED PROGRAMS EDITOR  -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="programs">
                                <div class="lang-tabs mb-3">
                                    <button type="button" class="lang-tab active" data-lang="en">EN</button>
                                    <button type="button" class="lang-tab" data-lang="id">ID</button>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <label class="form-label mb-0" style="font-size: 0.85rem;">Featured Programs List</label>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="addProgramBtn" style="font-size: 0.75rem;">
                                        <i class="bi bi-plus-circle me-1"></i> Add Featured Program
                                    </button>
                                </div>

                                <div class="programs-list" id="programsList">
                                    <div class="ini-card program-item mb-2" data-program-id="1">
                                        <div class="d-flex gap-2 align-items-start flex-wrap">
                                            <span class="stat-drag-handle mt-2"><i class="bi bi-grip-vertical text-muted"></i></span>
                                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=120&h=120&fit=crop" class="program-thumb-mini rounded" alt="">
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Title EN</label>
                                                        <input type="text" class="form-control form-control-sm" value="Young Neuroscientist Training Program">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Title ID</label>
                                                        <input type="text" class="form-control form-control-sm" value="Program Pelatihan Ilmuwan Neurosains Muda">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                                        <select class="form-select form-select-sm">
                                                            <option>Education</option>
                                                            <option selected>Research</option>
                                                            <option>Community</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label>
                                                        <input type="text" class="form-control form-control-sm" value="Intensive 6-month training program for early-career neuroscience researchers across Indonesia.">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label>
                                                        <input type="text" class="form-control form-control-sm" value="Program pelatihan intensif 6 bulan untuk peneliti neurosains awal karir di seluruh Indonesia.">
                                                    </div>
                                                </div>
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA EN</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA Text EN" value="Learn More">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA ID</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA Text ID" value="Selengkapnya">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA URL</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA URL" value="/programs/young-scientist">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column gap-1 align-items-end">
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-program-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ini-card program-item mb-2" data-program-id="2">
                                        <div class="d-flex gap-2 align-items-start flex-wrap">
                                            <span class="stat-drag-handle mt-2"><i class="bi bi-grip-vertical text-muted"></i></span>
                                            <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=120&h=120&fit=crop" class="program-thumb-mini rounded" alt="">
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Title EN</label>
                                                        <input type="text" class="form-control form-control-sm" value="Brain Health Public Awareness">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Title ID</label>
                                                        <input type="text" class="form-control form-control-sm" value="Kampanye Kesehatan Otak Masyarakat">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                                        <select class="form-select form-select-sm">
                                                            <option selected>Community</option>
                                                            <option>Research</option>
                                                            <option>Education</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label>
                                                        <input type="text" class="form-control form-control-sm" value="Nationwide campaign promoting mental wellness and brain health education.">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label>
                                                        <input type="text" class="form-control form-control-sm" value="Kampanye nasional yang mempromosikan kesehatan mental dan edukasi kesehatan otak.">
                                                    </div>
                                                </div>
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA EN</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA Text EN" value="Get Involved">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA ID</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA Text ID" value="Ikut Berpartisipasi">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA URL</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA URL" value="/programs/brain-health">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column gap-1 align-items-end">
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-program-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ini-card program-item mb-2" data-program-id="3">
                                        <div class="d-flex gap-2 align-items-start flex-wrap">
                                            <span class="stat-drag-handle mt-2"><i class="bi bi-grip-vertical text-muted"></i></span>
                                            <img src="https://images.unsplash.com/photo-1475721025505-c089746615e4?w=120&h=120&fit=crop" class="program-thumb-mini rounded" alt="">
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Title EN</label>
                                                        <input type="text" class="form-control form-control-sm" value="National Neuroscience Conference 2025">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Title ID</label>
                                                        <input type="text" class="form-control form-control-sm" value="Konferensi Neurosains Nasional 2025">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                                        <select class="form-select form-select-sm">
                                                            <option selected>Research</option>
                                                            <option>Education</option>
                                                            <option>Community</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Description EN</label>
                                                        <input type="text" class="form-control form-control-sm" value="Annual conference bringing together neuroscientists and stakeholders from across Indonesia.">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">Description ID</label>
                                                        <input type="text" class="form-control form-control-sm" value="Konferensi tahunan yang mempertemukan ilmuwan neurosains dan pemangku kepentingan dari seluruh Indonesia.">
                                                    </div>
                                                </div>
                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA EN</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA Text EN" value="Register Now">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA ID</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA Text ID" value="Daftar Sekarang">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label mb-1" style="font-size: 0.7rem;">CTA URL</label>
                                                        <input type="text" class="form-control form-control-sm" placeholder="CTA URL" value="/programs/conference-2025">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column gap-1 align-items-end">
                                                <label class="form-check form-switch mb-0">
                                                    <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                                </label>
                                                <button type="button" class="btn btn-xs p-1 text-danger remove-program-btn"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 8: MEMBERSHIP CTA EDITOR     -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="cta">
                                <div class="lang-tabs mb-3">
                                    <button type="button" class="lang-tab active" data-lang="en">EN</button>
                                    <button type="button" class="lang-tab" data-lang="id">ID</button>
                                </div>

                                <div class="editor-form mb-3">
                                    <div class="form-group">
                                        <label class="form-label">CTA Title</label>
                                        <div class="lang-field" data-lang="en">
                                            <input type="text" class="form-control form-control-sm" data-field="cta_title_en" value="Join the Indonesia Neuroscience Institute">
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <input type="text" class="form-control form-control-sm" data-field="cta_title_id" value="Bergabung dengan Indonesia Neuroscience Institute">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <div class="lang-field" data-lang="en">
                                            <textarea class="form-control form-control-sm" rows="3" data-field="cta_desc_en">Connect with neuroscience professionals, access scientific programs, and become part of a growing national and international network.</textarea>
                                        </div>
                                        <div class="lang-field d-none" data-lang="id">
                                            <textarea class="form-control form-control-sm" rows="3" data-field="cta_desc_id">Terhubung dengan profesional neurosains, akses program ilmiah, dan menjadi bagian dari jaringan nasional dan internasional yang berkembang.</textarea>
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Primary Button Text</label>
                                            <div class="lang-field" data-lang="en">
                                                <input type="text" class="form-control form-control-sm" data-field="cta_btn_text_en" value="Become a Member">
                                            </div>
                                            <div class="lang-field d-none" data-lang="id">
                                                <input type="text" class="form-control form-control-sm" data-field="cta_btn_text_id" value="Jadilah Anggota">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Button URL</label>
                                            <input type="text" class="form-control form-control-sm" data-field="cta_btn_url" value="/membership/join">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Secondary CTA Text</label>
                                            <div class="lang-field" data-lang="en">
                                                <input type="text" class="form-control form-control-sm" data-field="cta_btn2_text_en" value="Learn About Membership Benefits">
                                            </div>
                                            <div class="lang-field d-none" data-lang="id">
                                                <input type="text" class="form-control form-control-sm" data-field="cta_btn2_text_id" value="Pelajari Manfaat Keanggotaan">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label mb-1" style="font-size: 0.8rem;">Secondary CTA URL</label>
                                            <input type="text" class="form-control form-control-sm" data-field="cta_btn2_url" value="/membership">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Background Image</label>
                                        <div class="image-picker" data-target="cta_bg_image">
                                            <div class="image-preview" id="cta_bg_image_preview">
                                                <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&h=300&fit=crop" alt="CTA BG Preview" class="w-100 rounded">
                                            </div>
                                            <div class="mt-2 d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 open-media-modal" data-target-field="cta_bg_image" style="font-size: 0.75rem;">
                                                    <i class="bi bi-image me-1"></i> Change Image
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CTA Visual Preview -->
                                <div class="mt-4">
                                    <label class="form-label mb-2" style="font-size: 0.85rem;"><i class="bi bi-eye text-primary me-1"></i> Preview</label>
                                    <div class="cta-preview rounded overflow-hidden" style="background: linear-gradient(135deg, var(--ini-deep-navy) 0%, var(--ini-primary-blue) 100%);">
                                        <div class="cta-preview-inner p-4 text-white text-center">
                                            <div class="h5 fw-bold mb-2">Join the Indonesia Neuroscience Institute</div>
                                            <p class="mb-3" style="font-size: 0.85rem; opacity: 0.9;">Connect with neuroscience professionals, access scientific programs, and become part of a growing national and international network.</p>
                                            <button class="btn btn-light btn-sm rounded-pill px-4 fw-semibold me-2" style="font-size: 0.8rem;">Become a Member</button>
                                            <button class="btn btn-outline-light btn-sm rounded-pill px-4" style="font-size: 0.8rem;">Learn More</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 9: PARTNERS EDITOR           -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="partners">
                                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <label class="form-label mb-0" style="font-size: 0.85rem;">Partners Grid</label>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="addPartnerBtn" style="font-size: 0.75rem;">
                                        <i class="bi bi-plus-circle me-1"></i> Add Partner
                                    </button>
                                </div>

                                <div class="partners-grid" id="partnersGrid">
                                    <div class="ini-card partner-item p-2" data-partner-id="1">
                                        <div class="partner-logo-wrap mb-2" id="partner_logo_1_preview">
                                            <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height: 60px; background: var(--ini-very-light-blue); font-weight: 700; color: var(--ini-primary-navy); font-size: 0.85rem;">UI</div>
                                        </div>
                                        <div class="mb-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_1" style="font-size: 0.7rem;">
                                                <i class="bi bi-image me-1"></i> Change Logo
                                            </button>
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                                            <input type="text" class="form-control form-control-sm partner-name-mini" value="Universitas Indonesia">
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                            <select class="form-select form-select-sm partner-cat-select">
                                                <option selected>Academic</option>
                                                <option>Hospital</option>
                                                <option>International</option>
                                                <option>Government</option>
                                                <option>Corporate</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                                            <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="https://ui.ac.id">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                            </label>
                                            <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="ini-card partner-item p-2" data-partner-id="2">
                                        <div class="partner-logo-wrap mb-2" id="partner_logo_2_preview">
                                            <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height: 60px; background: var(--ini-very-light-blue); font-weight: 700; color: var(--ini-primary-navy); font-size: 0.85rem;">UGM</div>
                                        </div>
                                        <div class="mb-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_2" style="font-size: 0.7rem;">
                                                <i class="bi bi-image me-1"></i> Change Logo
                                            </button>
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                                            <input type="text" class="form-control form-control-sm partner-name-mini" value="Universitas Gadjah Mada">
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                            <select class="form-select form-select-sm partner-cat-select">
                                                <option selected>Academic</option>
                                                <option>Hospital</option>
                                                <option>International</option>
                                                <option>Government</option>
                                                <option>Corporate</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                                            <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="https://ugm.ac.id">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                            </label>
                                            <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="ini-card partner-item p-2" data-partner-id="3">
                                        <div class="partner-logo-wrap mb-2" id="partner_logo_3_preview">
                                            <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height: 60px; background: #fee2e2; color: #b91c1c; font-weight: 700; font-size: 0.85rem;">RSCM</div>
                                        </div>
                                        <div class="mb-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_3" style="font-size: 0.7rem;">
                                                <i class="bi bi-image me-1"></i> Change Logo
                                            </button>
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                                            <input type="text" class="form-control form-control-sm partner-name-mini" value="RSCM Kencana">
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                            <select class="form-select form-select-sm partner-cat-select">
                                                <option>Academic</option>
                                                <option selected>Hospital</option>
                                                <option>International</option>
                                                <option>Government</option>
                                                <option>Corporate</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                                            <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="https://rscm.co.id">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                            </label>
                                            <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="ini-card partner-item p-2" data-partner-id="4">
                                        <div class="partner-logo-wrap mb-2" id="partner_logo_4_preview">
                                            <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height: 60px; background: #dcfce7; color: #15803d; font-weight: 700; font-size: 0.85rem;">WHO</div>
                                        </div>
                                        <div class="mb-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_4" style="font-size: 0.7rem;">
                                                <i class="bi bi-image me-1"></i> Change Logo
                                            </button>
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                                            <input type="text" class="form-control form-control-sm partner-name-mini" value="World Health Organization">
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                            <select class="form-select form-select-sm partner-cat-select">
                                                <option>Academic</option>
                                                <option>Hospital</option>
                                                <option selected>International</option>
                                                <option>Government</option>
                                                <option>Corporate</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                                            <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="https://who.int">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                            </label>
                                            <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="ini-card partner-item p-2" data-partner-id="5">
                                        <div class="partner-logo-wrap mb-2" id="partner_logo_5_preview">
                                            <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height: 60px; background: #e0e7ff; color: #4338ca; font-weight: 700; font-size: 0.85rem;">ITB</div>
                                        </div>
                                        <div class="mb-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_5" style="font-size: 0.7rem;">
                                                <i class="bi bi-image me-1"></i> Change Logo
                                            </button>
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                                            <input type="text" class="form-control form-control-sm partner-name-mini" value="Institut Teknologi Bandung">
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                            <select class="form-select form-select-sm partner-cat-select">
                                                <option selected>Academic</option>
                                                <option>Hospital</option>
                                                <option>International</option>
                                                <option>Government</option>
                                                <option>Corporate</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                                            <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="https://itb.ac.id">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                            </label>
                                            <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>

                                    <div class="ini-card partner-item p-2" data-partner-id="6">
                                        <div class="partner-logo-wrap mb-2" id="partner_logo_6_preview">
                                            <div class="partner-logo-placeholder d-flex align-items-center justify-content-center rounded" style="height: 60px; background: #fef3c7; color: #b45309; font-weight: 700; font-size: 0.85rem;">KEMENKES</div>
                                        </div>
                                        <div class="mb-1">
                                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 rounded-pill open-media-modal" data-target-field="partner_logo_6" style="font-size: 0.7rem;">
                                                <i class="bi bi-image me-1"></i> Change Logo
                                            </button>
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Partner Name</label>
                                            <input type="text" class="form-control form-control-sm partner-name-mini" value="Kementerian Kesehatan RI">
                                        </div>
                                        <div class="mb-1">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Category</label>
                                            <select class="form-select form-select-sm partner-cat-select">
                                                <option>Academic</option>
                                                <option>Hospital</option>
                                                <option>International</option>
                                                <option selected>Government</option>
                                                <option>Corporate</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label mb-1" style="font-size: 0.7rem;">Website URL</label>
                                            <input type="text" class="form-control form-control-sm partner-url-mini" placeholder="https://..." value="https://kemkes.go.id">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label class="form-check form-switch mb-0">
                                                <input class="form-check-input form-check-input-sm" type="checkbox" checked>
                                            </label>
                                            <button type="button" class="btn btn-xs p-1 text-danger remove-partner-btn"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===================================== -->
                            <!-- SECTION 10: FOOTER EDITOR            -->
                            <!-- ===================================== -->
                            <div class="section-editor d-none" data-section="footer">
                                <div class="accordion" id="footerAccordion">
                                    <div class="accordion-item mb-2 border rounded overflow-hidden">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#footerOrg" style="font-size: 0.85rem; font-weight: 600;">
                                                <i class="bi bi-building text-primary me-2"></i> Organization Info
                                            </button>
                                        </h2>
                                        <div id="footerOrg" class="accordion-collapse collapse show" data-bs-parent="#footerAccordion">
                                            <div class="accordion-body p-3" style="font-size: 0.85rem;">
                                                <div class="form-group mb-2">
                                                    <label class="form-label mb-1" style="font-size: 0.75rem;">Organization Name</label>
                                                    <input type="text" class="form-control form-control-sm" data-field="footer_org_name" value="Indonesia Neuroscience Institute">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="form-label mb-1" style="font-size: 0.75rem;">Short Description</label>
                                                    <textarea class="form-control form-control-sm" rows="2" data-field="footer_org_desc">The leading national institution dedicated to advancing neuroscience research, education, and clinical practice across Indonesia.</textarea>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="form-label mb-1" style="font-size: 0.75rem;">Address</label>
                                                    <textarea class="form-control form-control-sm" rows="2" data-field="footer_address">Gedung Riset Neurosains, Jl. Raya Kesehatan No. 18, Jakarta Pusat, DKI Jakarta 10560, Indonesia</textarea>
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.75rem;">Email</label>
                                                        <input type="email" class="form-control form-control-sm" data-field="footer_email" value="info@ini.or.id">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label mb-1" style="font-size: 0.75rem;">Phone</label>
                                                        <input type="text" class="form-control form-control-sm" data-field="footer_phone" value="+62 21 3456 7890">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item mb-2 border rounded overflow-hidden">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#footerSocial" style="font-size: 0.85rem; font-weight: 600;">
                                                <i class="bi bi-share-fill text-primary me-2"></i> Social Media
                                            </button>
                                        </h2>
                                        <div id="footerSocial" class="accordion-collapse collapse" data-bs-parent="#footerAccordion">
                                            <div class="accordion-body p-3">
                                                <div class="row g-2">
                                                    <div class="col-md-6"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-instagram"></i></span><input type="text" class="form-control" data-field="footer_social_instagram" value="https://instagram.com/ini.indonesia"></div></div>
                                                    <div class="col-md-6"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-linkedin"></i></span><input type="text" class="form-control" data-field="footer_social_linkedin" value="https://linkedin.com/company/ini"></div></div>
                                                    <div class="col-md-6"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-youtube"></i></span><input type="text" class="form-control" data-field="footer_social_youtube" value="https://youtube.com/@INI_Official"></div></div>
                                                    <div class="col-md-6"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-facebook"></i></span><input type="text" class="form-control" data-field="footer_social_facebook" value="https://facebook.com/ini.indonesia"></div></div>
                                                    <div class="col-md-6"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-twitter-x"></i></span><input type="text" class="form-control" data-field="footer_social_twitter" value="https://x.com/INI_Official"></div></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item mb-2 border rounded overflow-hidden">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#footerLinks" style="font-size: 0.85rem; font-weight: 600;">
                                                <i class="bi bi-link-45deg text-primary me-2"></i> Quick Links
                                            </button>
                                        </h2>
                                        <div id="footerLinks" class="accordion-collapse collapse" data-bs-parent="#footerAccordion">
                                            <div class="accordion-body p-3">
                                                <div class="mb-2 d-flex gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="font-weight: 400;">About INI <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="font-weight: 400;">Programs <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="font-weight: 400;">Research <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="font-weight: 400;">News & Events <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="font-weight: 400;">Membership <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                </div>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control" placeholder="Add new link label...">
                                                    <button class="btn btn-sm btn-outline-primary rounded-end" type="button"><i class="bi bi-plus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item mb-2 border rounded overflow-hidden">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#footerLegal" style="font-size: 0.85rem; font-weight: 600;">
                                                <i class="bi bi-shield-check text-primary me-2"></i> Legal Links
                                            </button>
                                        </h2>
                                        <div id="footerLegal" class="accordion-collapse collapse" data-bs-parent="#footerAccordion">
                                            <div class="accordion-body p-3">
                                                <div class="mb-2 d-flex gap-2 flex-wrap">
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2" style="font-weight: 400;">Privacy Policy <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2" style="font-weight: 400;">Terms of Service <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                    <span class="badge bg-light text-dark rounded-pill px-3 py-2" style="font-weight: 400;">Cookie Policy <i class="bi bi-x-circle ms-1 text-danger cursor-pointer"></i></span>
                                                </div>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control" placeholder="Add legal label...">
                                                    <button class="btn btn-sm btn-outline-primary rounded-end" type="button"><i class="bi bi-plus"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion-item border rounded overflow-hidden">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#footerCopy" style="font-size: 0.85rem; font-weight: 600;">
                                                <i class="bi bi-c-circle text-primary me-2"></i> Copyright
                                            </button>
                                        </h2>
                                        <div id="footerCopy" class="accordion-collapse collapse show" data-bs-parent="#footerAccordion">
                                            <div class="accordion-body p-3">
                                                <label class="form-label mb-1" style="font-size: 0.75rem;">Copyright Text</label>
                                                <input type="text" class="form-control form-control-sm" data-field="footer_copyright" value="© 2026 Indonesia Neuroscience Institute. All rights reserved.">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div><!-- End editor body -->
                    </div>
                </div><!-- End builder-middle -->

                <!-- RIGHT PANEL: Live Preview -->
                <div class="builder-right">
                    <div class="ini-card p-0 h-100 overflow-hidden">
                        <div class="live-preview-wrap" id="livePreviewWrap">
                            <div class="preview-header">
                                <div class="preview-title">Live Preview</div>
                                <button type="button" class="preview-open-btn" id="previewOpenNewTabBtn">
                                    <i class="bi bi-box-arrow-up-right"></i> Open in new tab
                                </button>
                            </div>
                            <div class="preview-inner-scroll" id="livePreviewBody">

                                <!-- Mini Navbar -->
                                <nav class="pv-nav-mini">
                                    <a class="pv-logo-mini" href="#">
                                        <div class="pv-logo-icon-mini"><i class="bi bi-bezier2"></i></div>
                                        <div class="pv-logo-text-mini">
                                            <span class="pv-brand-mini">INI</span>
                                            <span class="pv-brand-sub-mini">Indonesia Neuroscience Institute</span>
                                        </div>
                                    </a>
                                    <ul class="pv-nav-links-mini">
                                        <li><a href="#">About</a></li>
                                        <li><a href="#">Programs</a></li>
                                        <li><a href="#">Research</a></li>
                                        <li><a href="#">News</a></li>
                                        <li><a href="#">Events</a></li>
                                    </ul>
                                    <i class="bi bi-search pv-nav-search-mini"></i>
                                </nav>

                                <!-- Hero Mini -->
                                <section class="pv-hero-mini" id="pvHeroMini">
                                    <div class="pv-hero-overlay-mini"></div>
                                    <div class="pv-hero-badges" id="pvHeroBadges">
                                        <span class="pv-hero-badge" data-pv="hero_badge">PEOPLE</span>
                                        <span class="pv-hero-badge" data-pv="hero_badge">SCIENCE</span>
                                        <span class="pv-hero-badge" data-pv="hero_badge">A BRIGHTER TOMORROW</span>
                                    </div>
                                    <h1 class="pv-hero-title-mini" data-pv="hero_title_en">Advancing Neuroscience for a Healthier Indonesia</h1>
                                    <p class="pv-hero-sub-mini" data-pv="hero_subtitle_en">Collaborative research, education, and innovation towards better brain health for all.</p>
                                    <div class="pv-hero-actions-mini">
                                        <button class="pv-btn-mini pv-btn-mini-primary" data-pv="hero_cta1_text_en">Learn More <i class="bi bi-arrow-right"></i></button>
                                        <button class="pv-btn-mini pv-btn-mini-outline" data-pv="hero_cta2_text_en">Our Programs</button>
                                    </div>
                                    <div class="pv-hero-side-img" id="pvHeroSideImg" style="background-image:url('https://images.unsplash.com/photo-1559757175-5700dde675bc?w=600&h=400&fit=crop');"></div>
                                    <!-- Carousel dots -->
                                    <div style="position:absolute; bottom:12px; left:20px; display:flex; gap:6px; z-index:2;">
                                        <span style="width:24px; height:3px; border-radius:2px; background:rgba(11,58,130,0.85);"></span>
                                        <span style="width:10px; height:3px; border-radius:2px; background:rgba(11,58,130,0.25);"></span>
                                        <span style="width:10px; height:3px; border-radius:2px; background:rgba(11,58,130,0.25);"></span>
                                        <span style="width:10px; height:3px; border-radius:2px; background:rgba(11,58,130,0.25);"></span>
                                    </div>
                                </section>

                                <!-- Key Statistics Mini -->
                                <section class="pv-preview-card" id="pvStatsMini">
                                    <div class="pv-section-head-mini">
                                        <div class="pv-section-title-mini">Key Statistics</div>
                                    </div>
                                    <div class="pv-stats-grid-mini" id="pvMiniStatsGrid">
                                        <div class="pv-stat-card-mini">
                                            <div class="pv-stat-icon-mini bg-blue-50 text-blue-600"><i class="bi bi-people-fill"></i></div>
                                            <div class="pv-stat-value-mini">2,847</div>
                                            <div class="pv-stat-label-mini">Total Members</div>
                                        </div>
                                        <div class="pv-stat-card-mini">
                                            <div class="pv-stat-icon-mini bg-green-50 text-green-600"><i class="bi bi-person-check-fill"></i></div>
                                            <div class="pv-stat-value-mini">2,341</div>
                                            <div class="pv-stat-label-mini">Active Members</div>
                                        </div>
                                        <div class="pv-stat-card-mini">
                                            <div class="pv-stat-icon-mini bg-purple-50 text-purple-600"><i class="bi bi-journal-text"></i></div>
                                            <div class="pv-stat-value-mini">56</div>
                                            <div class="pv-stat-label-mini">Published Pages</div>
                                        </div>
                                        <div class="pv-stat-card-mini">
                                            <div class="pv-stat-icon-mini bg-amber-50 text-amber-600"><i class="bi bi-calendar-event-fill"></i></div>
                                            <div class="pv-stat-value-mini">8</div>
                                            <div class="pv-stat-label-mini">Upcoming Events</div>
                                        </div>
                                    </div>
                                </section>

                                <!-- Focus Areas Mini -->
                                <section class="pv-preview-card" style="border-top:none;" id="pvFocusMini">
                                    <div class="pv-section-head-mini">
                                        <div class="pv-section-title-mini">Our Focus Areas</div>
                                        <a href="#" class="pv-view-all-mini">View All <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                    <div class="pv-focus-grid-mini" id="pvMiniFocusGrid">
                                        <div class="pv-focus-card-mini">
                                            <div class="pv-focus-icon-mini"><i class="bi bi-search"></i></div>
                                            <div class="pv-focus-title-mini">Research</div>
                                            <div class="pv-focus-desc-mini">Advancing brain science through collaboration</div>
                                        </div>
                                        <div class="pv-focus-card-mini">
                                            <div class="pv-focus-icon-mini"><i class="bi bi-mortarboard-fill"></i></div>
                                            <div class="pv-focus-title-mini">Education</div>
                                            <div class="pv-focus-desc-mini">Building the next generation of neuroscientists</div>
                                        </div>
                                        <div class="pv-focus-card-mini">
                                            <div class="pv-focus-icon-mini"><i class="bi bi-lightbulb-fill"></i></div>
                                            <div class="pv-focus-title-mini">Clinical Innovation</div>
                                            <div class="pv-focus-desc-mini">Translating research into real-world impact</div>
                                        </div>
                                        <div class="pv-focus-card-mini">
                                            <div class="pv-focus-icon-mini"><i class="bi bi-people-fill"></i></div>
                                            <div class="pv-focus-title-mini">Community</div>
                                            <div class="pv-focus-desc-mini">A healthier Indonesia through wider awareness</div>
                                        </div>
                                    </div>
                                </section>

                                <!-- SEO Card Mini -->
                                <section class="seo-card" style="margin-top:0;">
                                    <div class="seo-card-header">
                                        <div class="seo-card-title"><i class="bi bi-search text-primary"></i> Homepage SEO</div>
                                        <div>
                                            <span class="seo-status-good"><i class="bi bi-check-circle-fill"></i> Good</span>
                                            <button type="button" class="seo-manage-btn ms-2">Manage SEO</button>
                                        </div>
                                    </div>
                                    <div class="seo-row">
                                        <div class="seo-row-title">SEO Title</div>
                                        <div class="seo-row-val">Indonesia Neuroscience Institute (INI) | A Brighter Mind, A Healthier Indonesia</div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span style="width:10px; height:10px; border-radius:50%; background:#10b981;"></span>
                                            <span style="font-size:0.6rem; color:var(--ini-secondary-gray); font-weight:500;">Title length (58/60)</span>
                                        </div>
                                    </div>
                                    <div class="seo-row">
                                        <div class="seo-row-title">Meta Description</div>
                                        <div class="seo-row-val">Indonesia Neuroscience Institute (INI) advances brain health through research, education, and innovation. Together for a brighter mind and a healthier Indonesia.</div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span style="width:10px; height:10px; border-radius:50%; background:#10b981;"></span>
                                            <span style="font-size:0.6rem; color:var(--ini-secondary-gray); font-weight:500;">Meta description (153/160)</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span style="width:10px; height:10px; border-radius:50%; background:#10b981;"></span>
                                                <span style="font-size:0.6rem; color:var(--ini-secondary-gray); font-weight:500;">Open Graph image</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span style="width:10px; height:10px; border-radius:50%; background:#10b981;"></span>
                                                <span style="font-size:0.6rem; color:var(--ini-secondary-gray); font-weight:500;">Structured data</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <span style="width:10px; height:10px; border-radius:50%; background:#10b981;"></span>
                                                <span style="font-size:0.6rem; color:var(--ini-secondary-gray); font-weight:500;">Canonical URL</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="seo-url-mini mt-2">
                                        <i class="bi bi-link-45deg"></i>
                                        https://ini.or.id
                                        <i class="bi bi-arrow-up-right-square"></i>
                                    </div>
                                </section>

                            </div><!-- preview-inner-scroll -->
                        </div><!-- live-preview-wrap -->
                    </div>
                </div><!-- End builder-right -->
            </div><!-- End builder-layout -->

            <!-- Save / Discard Action Bar -->
            <div class="save-action-bar mt-3 d-flex justify-content-between align-items-center gap-3 flex-wrap" id="saveActionBar">
                <div class="d-flex align-items-center gap-2">
                    <span class="save-status-dot" id="saveStatusDot"></span>
                    <span class="save-status-text" id="saveStatusText">Changes are not saved</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="discardChangesBtn" style="font-size: 0.8rem;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Discard Changes
                    </button>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="saveChangesBtn" style="font-size: 0.8rem;">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </div>

        </div><!-- End dashboard-container -->
    </div><!-- End admin-content -->
</main>

<!-- ===================================== -->
<!-- MEDIA SELECTOR MODAL                 -->
<!-- ===================================== -->
<div class="modal fade" id="mediaSelectorModal" tabindex="-1" aria-labelledby="mediaSelectorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--border-radius-lg);">
            <div class="modal-header py-2 px-3" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title fs-6 fw-semibold" id="mediaSelectorLabel" style="color: var(--ini-primary-navy);">
                    <i class="bi bi-images text-primary me-1"></i> Media Library
                </h5>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="media-search input-group input-group-sm mb-3">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="mediaSearchInput" placeholder="Search images by filename...">
                </div>
                <div class="media-grid" id="mediaGrid">
                    <!-- media items -->
                </div>
            </div>
            <div class="modal-footer py-2 px-3 justify-content-between border-top" style="border-color: var(--border-color);">
                <small class="text-muted" id="mediaSelectedInfo">No image selected</small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal" style="font-size: 0.8rem;">Cancel</button>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="selectMediaBtn" disabled style="font-size: 0.8rem;">Select Image</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================================== -->
<!-- HOMEPAGE PREVIEW MODAL               -->
<!-- ===================================== -->
<div class="modal fade" id="homepagePreviewModal" tabindex="-1" aria-labelledby="homepagePreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--border-radius-lg); overflow: hidden;">
            <div class="modal-header py-2 px-3" style="background: var(--ini-white); border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title fs-6 fw-semibold" id="homepagePreviewLabel" style="color: var(--ini-primary-navy);">
                    <i class="bi bi-eye text-primary me-1"></i> Homepage Preview
                </h5>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="homepagePreviewBody">
                <!-- Public Preview Rendered Here -->
            </div>
        </div>
    </div>
</div>

<!-- ===================================== -->
<!-- STATISTIC EDIT MODAL                 -->
<!-- ===================================== -->
<div class="modal fade" id="statEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--border-radius-lg);">
            <div class="modal-header py-2 px-3 border-bottom">
                <h5 class="modal-title fs-6 fw-semibold" style="color: var(--ini-primary-navy);">
                    <i class="bi bi-pencil-square text-primary me-1"></i> Edit Statistic
                </h5>
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <div class="form-group mb-2">
                    <label class="form-label mb-1" style="font-size: 0.8rem;">Label</label>
                    <input type="text" class="form-control form-control-sm" id="statEditLabel" value="Members">
                </div>
                <div class="form-group mb-2">
                    <label class="form-label mb-1" style="font-size: 0.8rem;">Value</label>
                    <input type="text" class="form-control form-control-sm" id="statEditValue" value="2,847">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label mb-1" style="font-size: 0.8rem;">Suffix (optional)</label>
                        <input type="text" class="form-control form-control-sm" id="statEditSuffix" placeholder="+ % etc.">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label mb-1" style="font-size: 0.8rem;">Display Order</label>
                        <input type="number" class="form-control form-control-sm" id="statEditOrder" value="1" min="0">
                    </div>
                </div>
                <div class="form-group mb-2">
                    <label class="form-label mb-1" style="font-size: 0.8rem;">Icon Class (Bootstrap Icons)</label>
                    <input type="text" class="form-control form-control-sm" id="statEditIcon" value="bi bi-people-fill">
                </div>
            </div>
            <div class="modal-footer py-2 px-3 border-top">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal" style="font-size: 0.8rem;">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" id="saveStatEditBtn" style="font-size: 0.8rem;">Save</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
