<?php

namespace App\Providers;

use App\Models\Carousel;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Content;
use App\Models\Gallery;
use App\Models\User;
use App\Policies\CarouselPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\CommentPolicy;
use App\Policies\ContentPolicy;
use App\Policies\GalleryPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Content::class, ContentPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);
        Gate::policy(Gallery::class, GalleryPolicy::class);
        Gate::policy(Carousel::class, CarouselPolicy::class);
    }
}