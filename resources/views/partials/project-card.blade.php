@php
    $category = $project->category ?? 'web';
    $icons = ['ai' => 'fa-brain', 'design' => 'fa-palette', 'web' => 'fa-laptop-code'];
    $labels = ['ai' => 'AI / Tech', 'design' => 'Design', 'web' => 'Web Dev', 'wordpress' => 'WordPress'];
    $techStr = is_array($project->technologies) ? implode(',', $project->technologies) : '';
@endphp
<div class="project-card" data-cat="{{ $category }}"
     data-modal="1"
     data-title="{{ $project->title }}"
     data-desc="{{ $project->description }}"
     data-details="{{ $project->details ?? '' }}"
     data-tech="{{ $techStr }}"
     data-url="{{ $project->url ?? '' }}"
     data-github="{{ $project->github_url ?? '' }}">
    <div class="project-thumb">
        @if($project->image)
            <img src="{{ $project->image }}" alt="Screenshot of {{ $project->title }}" loading="lazy" decoding="async" width="1200" height="750" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
        @else
            <div class="project-visual {{ $category }}">
                <span class="project-visual-label">{{ $project->title }}</span>
            </div>
        @endif
        <span class="project-thumb-label">{{ $labels[$category] ?? 'Project' }}</span>
    </div>
    <div class="project-body">
        <div class="project-title">{{ $project->title }}</div>
        <div class="project-desc">{{ Str::limit($project->description, 100) }}</div>
        @if(!empty($project->technologies))
            <div class="project-tech">
                @foreach($project->technologies as $tech)
                    <span>{{ $tech }}</span>
                @endforeach
            </div>
        @endif
        @if($project->url || $project->github_url)
            <div class="project-links">
                @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer" class="project-link" onclick="event.stopPropagation()">View Live {!! \App\Support\Icons::html('arrow-right', 14) !!}</a>
                @endif
                @if(($project->url ?? '') === '/demos/strikeline-game-ui/')
                    <a href="/demos/strikeline-game-ui-kit/" target="_blank" rel="noopener noreferrer" class="project-link" onclick="event.stopPropagation()">UI kit {!! \App\Support\Icons::html('arrow-right', 14) !!}</a>
                @endif
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="project-link" onclick="event.stopPropagation()">GitHub {!! \App\Support\Icons::html('github', 14) !!}</a>
                @endif
            </div>
        @else
            <span class="project-link">View details {!! \App\Support\Icons::html('arrow-right', 14) !!}</span>
        @endif
    </div>
</div>
