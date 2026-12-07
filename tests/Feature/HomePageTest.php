<?php

use App\Models\Post;

it('shows posts newest first', function () {
    $olderPost = Post::factory()->create(['created_at' => now()->subDay()]);
    $newerPost = Post::factory()->create();

    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder([$newerPost->title, $olderPost->title]);
});

it('shows only the start of a long post body', function () {
    $post = Post::factory()->create(['body' => str_repeat('a', 200).'UNIQUE_ENDING']);

    $this->get('/')
        ->assertSee(Str::limit($post->body, 150))
        ->assertDontSee('UNIQUE_ENDING');
});
