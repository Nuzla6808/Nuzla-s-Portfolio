@extends('layouts.app')

@section('content')
<div class="projects-page-container">
    <div class="section-header" style="text-align: center; margin-bottom: 60px;">
        <h1 class="page-title">
            <i class="fas fa-code section-icon"></i>
            Frontend Developer Projects
        </h1>
        <p class="page-subtitle">Building responsive and interactive web applications with modern technologies</p>
    </div>

    <div class="projects-grid">
        @foreach($projects as $project)
        <div class="project-card">
            <div class="project-content">
                <h3 class="project-title">{{ $project['title'] }}</h3>
                <p class="project-description">{{ $project['description'] }}</p>
                <div class="project-tags">
                    @foreach($project['tags'] as $tag)
                    <span class="project-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            <a href="{{ $project['link'] }}" class="project-link">
                <i class="fas fa-external-link-alt"></i>
                View Project
            </a>
        </div>
        @endforeach
    </div>

    <div class="back-to-portfolio" style="text-align: center; margin-top: 60px;">
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i>
            Back to Portfolio
        </a>
    </div>
</div>

<style>
    .projects-page-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 80px 20px;
    }

    .page-title {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #00D9FF, #7B68EE);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
    }

    .page-subtitle {
        font-size: 1.2rem;
        color: #999;
        margin-bottom: 20px;
    }

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .project-card {
        background: linear-gradient(135deg, rgba(123, 104, 238, 0.1), rgba(0, 217, 255, 0.05));
        border: 1px solid rgba(0, 217, 255, 0.2);
        border-radius: 12px;
        padding: 25px;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .project-card:hover {
        transform: translateY(-10px);
        border-color: rgba(0, 217, 255, 0.5);
        box-shadow: 0 20px 60px rgba(0, 217, 255, 0.2);
    }

    .project-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
    }

    .project-description {
        font-size: 0.95rem;
        color: #b0b0b0;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .project-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .project-tag {
        display: inline-block;
        background: rgba(0, 217, 255, 0.15);
        color: #00D9FF;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid rgba(0, 217, 255, 0.3);
    }

    .project-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #00D9FF;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .project-link:hover {
        color: #7B68EE;
        gap: 12px;
    }

    .btn {
        display: inline-block;
        padding: 12px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #00D9FF, #7B68EE);
        color: #1a1a1a;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);
    }

    @media (max-width: 768px) {
        .projects-page-container {
            padding: 40px 20px;
        }

        .page-title {
            font-size: 2.5rem;
        }

        .projects-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
