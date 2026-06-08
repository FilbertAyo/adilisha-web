<x-landing-layout>
    <div class="hero-wrap2" style="background-image: url('{{ asset('front-end/images/hero_bg.jpg') }}');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-7 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
             <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
               <span class="mr-2"><a href="{{ route('home') }}">Home</a></span> 
               <span class="mr-2"><a href="{{ route('blog') }}">Blog</a></span> 
               <span>Blog Details</span>
             </p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">{{ $blog->title }}</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section ftco-degree-bg">
      <div class="container">
        <div class="row">
          <div class="col-md-8 ftco-animate">
            <h2 class="mb-3">{{ $blog->title }}</h2>
            
            @if($blog->featured_image)
              <p>
                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="img-fluid">
              </p>
            @endif

            @if($blog->excerpt)
              <p class="lead">{{ $blog->excerpt }}</p>
            @endif

            <div class="blog-content">
              @if($blog->content !== strip_tags($blog->content))
                {!! $blog->content !!}
              @else
                {!! nl2br(e($blog->content)) !!}
              @endif
            </div>
            
            <div class="about-author d-flex p-5 bg-light mt-5">
              @if($blog->author_image)
                <div class="bio align-self-md-center mr-5">
                  <img src="{{ asset('storage/' . $blog->author_image) }}" alt="{{ $blog->author_name }}" class="img-fluid mb-4 rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                </div>
              @endif
              <div class="desc align-self-md-center">
                <h5>{{ $blog->author_name }}</h5>
                @if($blog->author_position)
                  <p class="text-muted mb-2">{{ $blog->author_position }}</p>
                @endif
                <p class="mb-0">
                  <small class="text-muted">
                    Published on {{ $blog->published_at->format('F d, Y') }}
                  </small>
                </p>
              </div>
            </div>

          </div> <!-- .col-md-8 -->
          <div class="col-md-4 sidebar ftco-animate">
            @if($recentBlogs->count() > 0)
              <div class="sidebar-box ftco-animate">
                <h3>Recent Blog Posts</h3>
                @foreach($recentBlogs as $recentBlog)
                  <div class="block-21 mb-4 d-flex">
                    <a href="{{ route('blog.show', $recentBlog->slug) }}" class="blog-img mr-4" 
                       style="background-image: url('{{ $recentBlog->featured_image ? asset('storage/' . $recentBlog->featured_image) : asset('front-end/images/image_1.jpg') }}');"></a>
                    <div class="text">
                      <h3 class="heading">
                        <a href="{{ route('blog.show', $recentBlog->slug) }}">{{ Str::limit($recentBlog->title, 60) }}</a>
                      </h3>
                      <div class="meta">
                        <div><a href="#"><span class="icon-calendar"></span> {{ $recentBlog->published_at->format('M d, Y') }}</a></div>
                        <div><a href="#"><span class="icon-person"></span> {{ $recentBlog->author_name }}</a></div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif

            <div class="sidebar-box ftco-animate">
              <h3>About This Blog</h3>
              <p>Stay updated with the latest news, stories, and insights from Adilisha. Follow our journey in empowering communities through STEM education and innovation.</p>
            </div>
          </div>

        </div>
      </div>
    </section> <!-- .section -->

    <style>
      .blog-content {
        line-height: 1.8;
        color: #4a4a4a;
      }
      .blog-content h2,
      .blog-content h3,
      .blog-content h4 {
        margin-top: 1.75rem;
        margin-bottom: 1rem;
        color: #1a1a1a;
      }
      .blog-content p {
        margin-bottom: 1.25rem;
      }
      .blog-content ul,
      .blog-content ol {
        margin-bottom: 1.25rem;
        padding-left: 1.5rem;
      }
      .blog-content li {
        margin-bottom: 0.5rem;
      }
      .blog-content img {
        max-width: 100%;
        height: auto;
        border-radius: 6px;
        margin: 1rem 0;
      }
      .blog-content blockquote {
        border-left: 4px solid #0d78b8;
        padding-left: 1rem;
        margin: 1.5rem 0;
        color: #555;
        font-style: italic;
      }
      .blog-content a {
        color: #0d78b8;
        text-decoration: underline;
      }
      .blog-content table {
        width: 100%;
        margin-bottom: 1.25rem;
        border-collapse: collapse;
      }
      .blog-content table td,
      .blog-content table th {
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.75rem;
      }
    </style>

 </x-landing-layout>