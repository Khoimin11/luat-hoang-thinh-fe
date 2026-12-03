<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PracticeArea;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function show(string $slug): View
    {
        $post = Post::published()->with('category')->where('slug', $slug)->firstOrFail();
        $article = $this->prepareContent($post->content ?? '');
        $content = $article['content'];
        $toc = $article['toc'];

        $practiceAreas = PracticeArea::where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')->get();
        $area = $post->practiceAreas()->where('is_active', true)
            ->whereHas('group', fn ($query) => $query->where('is_active', true))
            ->orderBy('sort_order')->orderBy('practice_areas.id')->first();

        $breadcrumbs = [['label' => 'Trang chủ', 'url' => route('home')]];
        if ($area) {
            $breadcrumbs[] = ['label' => 'Lĩnh vực hoạt động', 'url' => route('practice-areas')];
            $breadcrumbs[] = ['label' => $area->menu_label ?: $area->name, 'url' => route('practice-areas.show', $area->slug)];
        } else {
            $breadcrumbs[] = ['label' => 'Kiến thức pháp lý', 'url' => route('news')];
            $breadcrumbs[] = ['label' => $post->category->name, 'url' => route('news.category', $post->category->slug)];
        }
        $breadcrumbs[] = ['label' => $post->title];

        $latestPosts = Post::published()->where('id', '!=', $post->id)
            ->latest('published_at')->orderByDesc('id')->take(5)->get();
        $relatedPosts = Post::published()->where('id', '!=', $post->id)
            ->where('post_category_id', $post->post_category_id)
            ->latest('published_at')->orderByDesc('id')->take(4)->get();

        return view('pages.article-detail', compact(
            'post', 'content', 'toc', 'practiceAreas', 'breadcrumbs', 'latestPosts', 'relatedPosts'
        ));
    }

    private function prepareContent(string $html): array
    {
        if (trim($html) === '') {
            return ['content' => '', 'toc' => []];
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);

        try {
            $document->loadHTML('<meta charset="utf-8"><body>'.$html.'</body>', LIBXML_HTML_NODEFDTD);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        $xpath = new DOMXPath($document);
        $usedIds = [];
        $toc = [];

        foreach ($xpath->query('//*[@id and not(self::h2 or self::h3)]') as $element) {
            if ($element instanceof DOMElement) {
                $usedIds[$element->getAttribute('id')] = true;
            }
        }

        foreach ($xpath->query('//body//h2 | //body//h3') as $heading) {
            if (! $heading instanceof DOMElement) {
                continue;
            }

            $title = trim(preg_replace('/\s+/u', ' ', $heading->textContent));
            if ($title === '') {
                continue;
            }

            $base = $heading->getAttribute('id') ?: (Str::slug($title) ?: 'muc');
            $id = $base;
            for ($suffix = 2; isset($usedIds[$id]); $suffix++) {
                $id = $base.'-'.$suffix;
            }

            $usedIds[$id] = true;
            $heading->setAttribute('id', $id);
            $item = ['id' => $id, 'title' => $title, 'children' => []];

            if ($heading->tagName === 'h3' && $toc !== []) {
                $toc[array_key_last($toc)]['children'][] = $item;
            } else {
                $toc[] = $item;
            }
        }

        $content = '';
        foreach ($document->getElementsByTagName('body')->item(0)->childNodes as $node) {
            $content .= $document->saveHTML($node);
        }

        return ['content' => $content, 'toc' => $toc];
    }
}
