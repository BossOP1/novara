<?php
/**
 * Blog posts, newest first: slug => details. To add one:
 *   1. Add an entry here.
 *   2. Copy blog-sample-post.php and set its $slug.
 *   3. Add that file to $pages in build.php.
 * 'draft' => true keeps a post out of search engines. The blog page itself is indexed once any post isn't a draft.
 */
return [
    'sample-post' => [
        'title'   => 'Sample Blog Post',
        'date'    => '2026-12-04',
        'draft'   => true,
        'excerpt' => 'This is a dummy post. Replace this text with a short summary of your article.',
        'img'     => '/assets/img/about/team-community.jpg',
        'alt'     => 'Novara Healthcare team at a community event',
        'body'    => <<<'HTML'
<p>This is a dummy post that shows how an article will look. Replace this text with your opening paragraph.</p>
<h2>First section heading</h2>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
<ul><li>First list item</li><li>Second list item</li><li>Third list item</li></ul>
<h2>Second section heading</h2>
<p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
HTML,
    ],
];
