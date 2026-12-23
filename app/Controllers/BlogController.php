<?php
namespace App\Controllers;

use App\Services\BlogService;
use App\Services\SiteProfileService;

final class BlogController extends BaseController
{
    public function __construct(private BlogService $blogService=new BlogService()) {}

    /** Only the practice's own bundled artwork is eligible as a topic fallback. */
    private static function topicArt(string $slug): string
    {
        if (!in_array($slug, ['colorectal','laparoscopy','hernia','digestive-health','surgery','help','cases'], true)) return '';
        $file = 'assets/images/practice/' . $slug . '.webp';
        return is_file(app_path($file)) ? '/' . $file : '';
    }

    private function libraryData(array $posts, array $categories): array
    {
        if ($this->isApiRequest || !SiteProfileService::practice()) return [];
        $art = [];
        foreach ($categories as $category) {
            $slug = $category['slug'] ?? '';
            $art[$slug] = self::topicArt($slug);
        }
        return ['practiceArticles' => $posts, 'topicArt' => $art];
    }

    public function index(): void
    {
        $this->requireModule('blog');
        $this->detectApiRequest();
        $this->seoKey = 'blog';

        $blogService = $this->blogService;
        $posts = $blogService->all();
        $categories = $blogService->categories();

        $this->render('public/blog', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => null,
        ] + $this->libraryData($posts, $categories));
    }

    public function show(string $slug): void
    {
        $this->requireModule('blog');
        $this->detectApiRequest();
        $blogService = $this->blogService;
        $post = $blogService->find($slug);

        // `find()` also serves the editor, so an unpublished post must be rejected
        // here as well as omitted from the index. Otherwise a retired article stays
        // publicly available to anyone with its old URL.
        if ($post === null || !$blogService->isPublic($post)) {
            $this->renderNotFound();
            return;
        }

        unset($post['_revision']);
        $content = $post['html'] ?? '';

        $title = $post['seo_title'] ?? $post['title'] ?? ucfirst(str_replace('-', ' ', $slug));
        $this->seoKey = 'blog.post';
        $keywords = $post['keywords'] ?? '';
        $this->seoOverrides = [
            'title' => $title,
            'description' => $post['seo_description'] ?? $post['excerpt'] ?? 'Read ' . $title,
            'og_image' => $post['og_image'] ?? $post['image'] ?? null,
            'keywords' => $keywords,
        ];

        $practice = !$this->isApiRequest && SiteProfileService::practice();
        $this->render('public/blog-post', [
            'content' => $content,
            'meta' => $post,
            'slug' => $slug,
        ] + ($practice ? ['topicImage' => self::topicArt((string)($post['category'] ?? ''))] : []));
    }

    public function category(string $slug): void
    {
        $this->requireModule('blog');
        $this->detectApiRequest();
        $this->seoKey = 'blog.category';

        $blogService = $this->blogService;
        $posts = $blogService->all();
        $categories = $blogService->categories();

        $filtered = array_values(array_filter($posts, fn($p) => ($p['category'] ?? '') === $slug));

        $categoryName = null;
        $description = '';
        foreach ($categories as $cat) {
            if (($cat['slug'] ?? '') === $slug) {
                $categoryName = $cat['name'] ?? $slug;
                $description = $cat['description'] ?? '';
                break;
            }
        }

        if ($categoryName === null || $blogService->categoryIsDisabled($slug)) $this->renderNotFound();

        $library = $this->libraryData($posts, $categories);
        $this->seoOverrides = [
            'title' => $categoryName . ($library ? ' — Patient guides' : ' — Blog'),
            'description' => $library && $description !== '' ? $description : 'Browse ' . $categoryName . ' articles and updates.',
        ];

        $this->render('public/blog', [
            'posts' => $filtered,
            'categories' => $categories,
            'activeCategory' => $slug,
            'categoryName' => $categoryName,
        ] + $library);
    }
}
