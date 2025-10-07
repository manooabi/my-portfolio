@extends('layouts.frontend')

@section('title', ($personal->name ?? 'Portfolio').' — '.$personal->designation ?? '')

@section('content')

{{-- HERO SECTION with Animated Background --}}
<section id="about" class="hero-modern">
  <div class="hero-bg-animation"></div>
  <div class="row align-items-center position-relative">
    <div class="col-lg-7 col-md-6 hero-content">
      <div class="badge-pill mb-3">
        <span class="status-dot"></span>
        Available for opportunities
      </div>
      <h1 class="hero-title" data-aos="fade-up">
        {{ $personal->name ?? 'Your Name' }}
      </h1>
      <h2 class="hero-subtitle" data-aos="fade-up" data-aos-delay="100">
        {{ $personal->designation ?? 'Your Title' }}
      </h2>
      <p class="hero-description" data-aos="fade-up" data-aos-delay="200">
        {{ $personal->bio ?? 'Short bio about you.' }}
      </p>

      <div class="hero-actions" data-aos="fade-up" data-aos-delay="300">
        @if(!empty($personal->social_links['linkedin']))
          <a class="btn-modern btn-primary" href="{{ $personal->social_links['linkedin'] }}" target="_blank">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            LinkedIn
          </a>
        @endif
        @if(!empty($personal->social_links['github']))
          <a class="btn-modern btn-secondary" href="{{ $personal->social_links['github'] }}" target="_blank">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            GitHub
          </a>
        @endif
        <a class="btn-modern btn-accent" href="#contact">
          Let's Talk
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>

    <div class="col-lg-5 col-md-6 text-center hero-image-col" data-aos="fade-left" data-aos-delay="400">
      <div class="profile-image-wrapper">
        @if(!empty($personal->profile_image))
          <img src="{{ asset('storage/'.$personal->profile_image) }}" class="profile-image" alt="{{ $personal->name }}">
          <div class="profile-glow"></div>
        @endif
      </div>
      <div class="contact-pills">
        <div class="contact-pill">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          {{ $personal->email ?? '' }}
        </div>
        @if($personal->address)
        <div class="contact-pill">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
          {{ $personal->address }}
        </div>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- EXPERIENCE SECTION --}}
<section id="experience" class="section-modern">
  <div class="section-header" data-aos="fade-up">
    <span class="section-label">Career Journey</span>
    <h2 class="section-title">Work Experience</h2>
  </div>
  
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="timeline-modern">
        @foreach($experiences as $index => $exp)
          <div class="timeline-item" data-aos="fade-right" data-aos-delay="{{ $index * 100 }}">
            <div class="timeline-marker"></div>
            <div class="timeline-content">
              <div class="timeline-date">{{ $exp->start_date ?? '-' }} - {{ $exp->end_date ?? 'Present' }}</div>
              <h4 class="timeline-title">{{ $exp->position_title }}</h4>
              <div class="timeline-company">{{ $exp->employer->name ?? '-' }}</div>
              <p class="timeline-description">{{ $exp->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
    
    <div class="col-lg-4">
      <div class="sticky-card" data-aos="fade-left">
        <div class="glass-card">
          <div class="card-icon">
            <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          </div>
          <h5 class="glass-card-title">Let's Connect</h5>
          <p class="glass-card-text">Interested in working together? Drop me a message!</p>
          <div class="contact-info-list">
            <a href="mailto:{{ $personal->email ?? '' }}" class="contact-link">
              <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
              {{ $personal->email ?? '—' }}
            </a>
          </div>
          <a class="btn-modern btn-block btn-primary mt-3" href="#contact">Send Message</a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- PROJECTS SECTION --}}
<section id="projects" class="section-modern">
  <div class="section-header" data-aos="fade-up">
    <span class="section-label">Portfolio</span>
    <h2 class="section-title">Featured Projects</h2>
  </div>

  <ul class="nav-tabs-modern mb-5" data-aos="fade-up" data-aos-delay="100">
  <li class="nav-tab-item">
    <button class="nav-tab-link active" data-bs-target="#workProjects" type="button">
      <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
      Work Projects
    </button>
  </li>
  <li class="nav-tab-item">
    <button class="nav-tab-link" data-bs-target="#freelanceProjects" type="button">
      <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
      Freelance Projects
    </button>
  </li>
</ul>
  <!-- <ul class="nav-tabs-modern mb-5" data-aos="fade-up" data-aos-delay="100">
    <li class="nav-tab-item">
      <button class="nav-tab-link active" data-bs-toggle="pill" data-bs-target="#workProjects">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
        Work Projects
      </button>
    </li>
    <li class="nav-tab-item">
      <button class="nav-tab-link" data-bs-toggle="pill" data-bs-target="#freelanceProjects">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        Freelance Projects
      </button>
    </li>
  </ul> -->

  <div class="tab-content">
    {{-- Work Projects --}}
    <div class="tab-pane fade show active" id="workProjects">
      <div class="row g-4">
        @forelse($workProjects as $index => $project)
          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
            <div class="project-card" data-bs-toggle="modal" data-bs-target="#projectModal{{ $project->id }}">
              <div class="project-image-wrapper">
                @if($project->image)
                  <img src="{{ asset('storage/'.$project->image) }}" class="project-image" alt="{{ $project->title }}">
                @endif
                <div class="project-overlay">
                  <div class="project-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                  </div>
                </div>
              </div>
              <div class="project-content">
                <div class="project-meta">{{ $project->employer->name ?? '' }}</div>
                <h5 class="project-title">{{ $project->title }}</h5>
                <p class="project-description">{{ Str::limit($project->description, 120) }}</p>
                <div class="project-footer">
                  <span class="project-link-text">View Details</span>
                  <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
              </div>
            </div>
          </div>

          {{-- Modal --}}
          <div class="modal fade modal-modern" id="projectModal{{ $project->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <button type="button" class="modal-close" data-bs-dismiss="modal">
                  <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
                <div class="modal-body">
                  @if($project->image)
                    <img src="{{ asset('storage/'.$project->image) }}" class="modal-image" alt="{{ $project->title }}">
                  @endif
                  <div class="modal-project-meta">{{ $project->employer->name ?? 'N/A' }}</div>
                  <h3 class="modal-title">{{ $project->title }}</h3>
                  <p class="modal-description">{{ $project->description }}</p>
                  @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="btn-modern btn-primary mt-3">
                      Visit Project
                      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
                    </a>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="empty-state">
              <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
              <p>No work projects yet.</p>
            </div>
          </div>
        @endforelse
      </div>
    </div>

    {{-- Freelance Projects --}}
    <div class="tab-pane fade" id="freelanceProjects">
      <div class="row g-4">
        @forelse($freelanceProjects as $index => $project)
          <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
            <div class="project-card" data-bs-toggle="modal" data-bs-target="#freelanceModal{{ $project->id }}">
              <div class="project-image-wrapper">
                @if($project->image)
                  <img src="{{ asset('storage/'.$project->image) }}" class="project-image" alt="{{ $project->title }}">
                @endif
                <div class="project-overlay">
                  <div class="project-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                  </div>
                </div>
              </div>
              <div class="project-content">
                <h5 class="project-title">{{ $project->title }}</h5>
                <p class="project-description">{{ Str::limit($project->description, 120) }}</p>
                <div class="project-footer">
                  <span class="project-link-text">View Details</span>
                  <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
              </div>
            </div>
          </div>

          {{-- Modal --}}
          <div class="modal fade modal-modern" id="freelanceModal{{ $project->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content">
                <button type="button" class="modal-close" data-bs-dismiss="modal">
                  <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
                <div class="modal-body">
                  @if($project->image)
                    <img src="{{ asset('storage/'.$project->image) }}" class="modal-image" alt="{{ $project->title }}">
                  @endif
                  <h3 class="modal-title">{{ $project->title }}</h3>
                  <p class="modal-description">{{ $project->description }}</p>
                  @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="btn-modern btn-primary mt-3">
                      Visit Project
                      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/></svg>
                    </a>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="empty-state">
              <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
              <p>No freelance projects yet.</p>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</section>

{{-- EDUCATION SECTION --}}
<section id="education" class="section-modern">
  <div class="section-header" data-aos="fade-up">
    <span class="section-label">Academic Background</span>
    <h2 class="section-title">Education</h2>
  </div>
  
  <div class="timeline-modern">
    @foreach($educations as $index => $edu)
      <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
        <div class="timeline-marker"></div>
        <div class="timeline-content">
          <div class="timeline-date">{{ $edu->start_date ?? '-' }} - {{ $edu->end_date ?? 'Present' }}</div>
          <h4 class="timeline-title">{{ $edu->course_title }}</h4>
          <div class="timeline-company">{{ $edu->institution->name ?? '-' }}</div>
          @if($edu->pass_category)
            <div class="timeline-badge">{{ $edu->pass_category }}</div>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</section>

{{-- SKILLS SECTION --}}
<section id="skills" class="section-modern">
  <div class="section-header" data-aos="fade-up">
    <span class="section-label">Expertise</span>
    <h2 class="section-title">Skills & Technologies</h2>
  </div>
  
  <div class="row g-4">
    @foreach($skillTitles as $index => $title)
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
        <div class="skills-card">
          <div class="skills-card-header">
            <div class="skills-icon">
              <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            </div>
            <h4 class="skills-card-title">{{ $title->name }}</h4>
          </div>
          <div class="skills-grid">
            @foreach($title->skills as $skill)
              <div class="skill-tag">
                @if($skill->icon)
                  <img src="{{ asset('storage/'.$skill->icon) }}" alt="{{ $skill->name }}" class="skill-icon">
                @endif
                <span class="skill-name">{{ $skill->name }}</span>
                @if($skill->level)
                  <span class="skill-level">{{ $skill->level }}</span>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>

{{-- CONTACT SECTION --}}
<section id="contact" class="section-modern">
  <div class="section-header text-center" data-aos="fade-up">
    <span class="section-label">Get In Touch</span>
    <h2 class="section-title">Let's Work Together</h2>
    <p class="section-subtitle">Have a project in mind? Let's discuss how we can collaborate.</p>
  </div>

  @if(session('success'))
    <div class="alert-modern alert-success" data-aos="fade-up">
      <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
      {{ session('success') }}
    </div>
  @endif

  <div class="row g-4 align-items-start">
    <div class="col-lg-7" data-aos="fade-right">
      <form action="{{ route('frontend.contact.submit') }}" method="POST" class="contact-form">
        @csrf
        <div class="form-group-modern">
          <label class="form-label-modern">Full Name</label>
          <input name="name" class="form-input-modern" value="{{ old('name') }}" placeholder="John Doe" required>
        </div>
        <div class="form-group-modern">
          <label class="form-label-modern">Email Address</label>
          <input name="email" type="email" class="form-input-modern" value="{{ old('email') }}" placeholder="john@example.com" required>
        </div>
        <div class="form-group-modern">
          <label class="form-label-modern">Your Message</label>
          <textarea name="message" rows="6" class="form-input-modern" placeholder="Tell me about your project..." required>{{ old('message') }}</textarea>
        </div>
        <button class="btn-modern btn-primary btn-large">
          Send Message
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        </button>
      </form>
    </div>

    <div class="col-lg-5" data-aos="fade-left">
      <div class="contact-info-card">
        <h5 class="contact-info-title">Other Ways to Reach Me</h5>
        <div class="contact-methods">
          <a href="mailto:{{ $personal->email ?? '' }}" class="contact-method">
            <div class="contact-method-icon">
              <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <div>
              <div class="contact-method-label">Email</div>
              <div class="contact-method-value">{{ $personal->email ?? '—' }}</div>
            </div>
          </a>
          
          @if(!empty($personal->social_links['linkedin']))
          <a href="{{ $personal->social_links['linkedin'] }}" target="_blank" class="contact-method">
            <div class="contact-method-icon">
              <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            </div>
            <div>
              <div class="contact-method-label">LinkedIn</div>
              <div class="contact-method-value">Connect with me</div>
            </div>
          </a>
          @endif
          
          @if(!empty($personal->social_links['github']))
          <a href="{{ $personal->social_links['github'] }}" target="_blank" class="contact-method">
            <div class="contact-method-icon">
              <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
            </div>
            <div>
              <div class="contact-method-label">GitHub</div>
              <div class="contact-method-value">View my code</div>
            </div>
          </a>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  // Initialize AOS (Animate On Scroll) library
  AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 50,
    delay: 100
  });

  // PROJECT TABS - Pure JavaScript Solution (no Bootstrap tab plugin)
  document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.nav-tab-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    // Remove Bootstrap's automatic tab initialization to prevent conflicts
    tabButtons.forEach(button => {
      // Remove Bootstrap data attributes temporarily during click
      button.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Get target from data attribute
        const targetId = this.getAttribute('data-bs-target');
        
        // Remove active from all buttons
        tabButtons.forEach(btn => btn.classList.remove('active'));
        
        // Remove show and active from all panes
        tabPanes.forEach(pane => {
          pane.classList.remove('show', 'active');
        });
        
        // Activate clicked button
        this.classList.add('active');
        
        // Show corresponding pane
        const targetPane = document.querySelector(targetId);
        if (targetPane) {
          targetPane.classList.add('show', 'active');
          
          // Refresh AOS after tab content is visible
          setTimeout(() => {
            AOS.refresh();
          }, 150);
        }
      });
    });
  });
</script>
@endpush
<!-- @push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  // Initialize AOS (Animate On Scroll) library
  AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 50,
    delay: 100
  });

  // PROJECT TABS FIX - Manual tab switching
  document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.nav-tab-link');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    console.log('Tab buttons found:', tabButtons.length); // Debug
    console.log('Tab panes found:', tabPanes.length); // Debug
    
    tabButtons.forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();
        
        console.log('Tab clicked:', this.getAttribute('data-bs-target')); // Debug
        
        // Remove active class from all buttons
        tabButtons.forEach(btn => btn.classList.remove('active'));
        
        // Remove active and show from all panes
        tabPanes.forEach(pane => {
          pane.classList.remove('show', 'active');
        });
        
        // Add active class to clicked button
        this.classList.add('active');
        
        // Show target pane
        const targetId = this.getAttribute('data-bs-target');
        const targetPane = document.querySelector(targetId);
        
        console.log('Target pane:', targetPane); // Debug
        
        if (targetPane) {
          targetPane.classList.add('show', 'active');
          
          // Refresh AOS animations after tab switch
          setTimeout(() => {
            AOS.refresh();
          }, 100);
        }
      });
    });
  });

  // Keep the original Bootstrap tab event listener as backup
  document.querySelectorAll('[data-bs-toggle="pill"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function () {
      AOS.refresh();
    });
  });
</script>
@endpus -->
<!-- @push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  // Initialize AOS (Animate On Scroll) library
  AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 50,
    delay: 100
  });

  // Refresh AOS on tab change for project tabs
  document.querySelectorAll('[data-bs-toggle="pill"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function () {
      AOS.refresh();
    });
  });
</script>
@endpush -->