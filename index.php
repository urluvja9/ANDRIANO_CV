<?php // index.php - CV Builder Form ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CV Builder — Craft Your Story</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="form-page">

  <div class="bg-texture"></div>

  <div class="form-wrapper">

    <header class="form-header">
      <div class="header-ornament">✦</div>
      <h1 class="form-title">CV Builder</h1>
      <p class="form-subtitle">Your story, beautifully told.</p>
      <div class="header-line"></div>
      <div id="progressWrap" style="margin-top:28px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
          <span style="font-size:.75rem;color:#a09880;letter-spacing:.06em;text-transform:uppercase;">Profile Completion</span>
          <span id="progressLabel" style="font-size:.75rem;color:#ff69b4;">0%</span>
        </div>
        <div style="background:rgba(255,255,255,.07);border-radius:99px;height:4px;">
          <div id="progressBar" style="height:4px;border-radius:99px;background:linear-gradient(90deg,#ff4d94,#ffafd7);width:0%;transition:width .4s ease;"></div>
        </div>
      </div>
    </header>

    <form action="cv.php" method="POST" enctype="multipart/form-data" class="cv-form" id="cvForm">

      <section class="form-section" data-section="01">
        <div class="section-label">
          <span class="section-num">01</span>
          <h2 class="section-title">Personal Information</h2>
        </div>
        <div class="field-grid">
          <div class="field-group photo-group">
            <label class="field-label" for="photo">Profile Photo</label>
            <div class="photo-upload-area" id="photoArea">
              <div class="photo-placeholder" id="photoPlaceholder">
                <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                  <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
                <span>Upload Photo</span>
                <small></small>
              </div>
              <img id="photoPreview" src="" alt="Preview" class="photo-preview hidden" />
            </div>
            <input type="file" id="photo" name="photo" accept="image/*" class="file-input" />
          </div>
          <div class="fields-right">
            <div class="field-group">
              <label class="field-label" for="full_name">Full Name <span class="req">*</span></label>
              <input type="text" id="full_name" name="full_name" class="field-input" placeholder="" required />
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label" for="job_title">Professional Title <span class="req">*</span></label>
                <input type="text" id="job_title" name="job_title" class="field-input" placeholder="" required />
              </div>
              <div class="field-group">
                <label class="field-label" for="email">Email Address <span class="req">*</span></label>
                <input type="email" id="email" name="email" class="field-input" placeholder="" required />
              </div>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label" for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label" for="location">Location</label>
                <input type="text" id="location" name="location" class="field-input" placeholder="" />
              </div>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label" for="linkedin">LinkedIn</label>
                <input type="url" id="linkedin" name="linkedin" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label" for="website">Portfolio / Website</label>
                <input type="url" id="website" name="website" class="field-input" placeholder="" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="form-section" data-section="02">
        <div class="section-label">
          <span class="section-num">02</span>
          <h2 class="section-title">Professional Summary</h2>
        </div>
        <div class="field-group">
          <label class="field-label" for="summary">About You <span class="req">*</span></label>
          <textarea id="summary" name="summary" class="field-textarea" rows="5"
            placeholder="" required></textarea>
          <span class="char-count"><span id="summaryCount">0</span> / 600</span>
        </div>
      </section>

      <section class="form-section" data-section="03">
        <div class="section-label">
          <span class="section-num">03</span>
          <h2 class="section-title">Work Experience</h2>
        </div>
        <div id="experienceContainer">
          <div class="repeatable-item" data-item="1">
            <div class="item-header">
              <span class="item-badge">Position 1</span>
              <button type="button" class="btn-remove" onclick="removeItem(this)" style="display:none;">✕ Remove</button>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Job Title</label>
                <input type="text" name="exp_title[]" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label">Company</label>
                <input type="text" name="exp_company[]" class="field-input" placeholder="" />
              </div>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Start Date</label>
                <input type="month" name="exp_start[]" class="field-input" />
              </div>
              <div class="field-group">
                <label class="field-label">End Date</label>
                <input type="month" name="exp_end[]" class="field-input" />
              </div>
            </div>
            <div class="field-group">
              <label class="field-label">Key Responsibilities & Achievements</label>
              <textarea name="exp_desc[]" class="field-textarea" rows="3"
                placeholder=""></textarea>
            </div>
          </div>
        </div>
        <button type="button" class="btn-add" onclick="addExperience()"><span>+</span> Add Another Position</button>
      </section>

      <section class="form-section" data-section="04">
        <div class="section-label">
          <span class="section-num">04</span>
          <h2 class="section-title">Education</h2>
        </div>
        <div id="educationContainer">
          <div class="repeatable-item" data-item="1">
            <div class="item-header">
              <span class="item-badge">Degree 1</span>
              <button type="button" class="btn-remove" onclick="removeItem(this)" style="display:none;">✕ Remove</button>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Degree / Qualification</label>
                <input type="text" name="edu_degree[]" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label">School / University</label>
                <input type="text" name="edu_school[]" class="field-input" placeholder="" />
              </div>
            </div>
            <div class="field-row">
              <div class="field-group">
                <label class="field-label">Year Graduated / Expected</label>
                <input type="text" name="edu_year[]" class="field-input" placeholder="" />
              </div>
              <div class="field-group">
                <label class="field-label">GWA / Honors (optional)</label>
                <input type="text" name="edu_gwa[]" class="field-input" placeholder="" />
              </div>
            </div>
          </div>
        </div>
        <button type="button" class="btn-add" onclick="addEducation()"><span>+</span> Add Another Degree</button>
      </section>

      <section class="form-section" data-section="05">
        <div class="section-label">
          <span class="section-num">05</span>
          <h2 class="section-title">Skills & Expertise</h2>
        </div>
        <div class="field-row">
          <div class="field-group">
            <label class="field-label" for="skills_tech">Technical Skills</label>
            <textarea id="skills_tech" name="skills_tech" class="field-textarea" rows="3"
              placeholder=""></textarea>
          </div>
          <div class="field-group">
            <label class="field-label" for="skills_soft">Soft Skills</label>
            <textarea id="skills_soft" name="skills_soft" class="field-textarea" rows="3"
              placeholder=""></textarea>
          </div>
        </div>
        <div class="field-group">
          <label class="field-label" for="languages">Languages</label>
          <input type="text" id="languages" name="languages" class="field-input"
            placeholder="" />
        </div>
      </section>

      <section class="form-section" data-section="06">
        <div class="section-label">
          <span class="section-num">06</span>
          <h2 class="section-title">Certifications & Awards</h2>
        </div>
        <div class="field-group">
          <label class="field-label" for="certifications">Certifications</label>
          <textarea id="certifications" name="certifications" class="field-textarea" rows="3"
            placeholder=""></textarea>
        </div>
        <div class="field-group">
          <label class="field-label" for="awards">Awards & Achievements</label>
          <textarea id="awards" name="awards" class="field-textarea" rows="3"
            placeholder=""></textarea>
        </div>
        <div class="field-group">
          <label class="field-label" for="interests">Interests & Hobbies</label>
          <input type="text" id="interests" name="interests" class="field-input"
            placeholder="" />
        </div>
      </section>

      <section class="form-section theme-section" data-section="07">
        <div class="section-label">
          <span class="section-num">07</span>
          <h2 class="section-title">CV Accent Color</h2>
        </div>
        <div class="theme-options">
          <label class="theme-swatch" style="--c:#ff6eb4">
            <input type="radio" name="accent_color" value="#ff6eb4" checked />
            <span class="swatch"></span>
            <small>Barbie</small>
          </label>
          <label class="theme-swatch" style="--c:#ff4d94">
            <input type="radio" name="accent_color" value="#ff4d94" />
            <span class="swatch"></span>
            <small>Fuchsia</small>
          </label>
          <label class="theme-swatch" style="--c:#ffafd7">
            <input type="radio" name="accent_color" value="#ffafd7" />
            <span class="swatch"></span>
            <small>Soft Pink</small>
          </label>
          <label class="theme-swatch" style="--c:#c9748f">
            <input type="radio" name="accent_color" value="#c9748f" />
            <span class="swatch"></span>
            <small>Mauve</small>
          </label>
          <label class="theme-swatch" style="--c:#a0446e">
            <input type="radio" name="accent_color" value="#a0446e" />
            <span class="swatch"></span>
            <small>Berry</small>
          </label>
          <label class="theme-swatch" style="--c:#7b2d52">
            <input type="radio" name="accent_color" value="#7b2d52" />
            <span class="swatch"></span>
            <small>Plum</small>
          </label>
        </div>
      </section>

      <div class="form-footer">
        <p class="footer-note">Fields marked <span class="req">*</span> are required.</p>
        <button type="submit" class="btn-generate" id="submitBtn">
          <span class="btn-text">Generate My CV</span>
          <span class="btn-arrow">→</span>
        </button>
      </div>

    </form>
  </div>

  <script src="form.js"></script>
</body>
</html>