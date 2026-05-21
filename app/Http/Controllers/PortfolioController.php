<?php

namespace App\Http\Controllers;

use App\Services\ContentService;

class PortfolioController extends Controller
{
    public function __construct(private ContentService $content) {}

    // ─── Home ───────────────────────────────────────────────
    public function home()
    {
        return view('home', [
            'profile' => $this->content->profile(),
            'featuredWorks' => $this->content->featuredWorks(),
            'skills' => $this->content->skills(),
            'skillCategories' => $this->content->skillCategories(),
            'featuredColors' => $this->content->featuredColorMap(),
        ]);
    }

    // ─── Works ──────────────────────────────────────────────
    public function worksIndex()
    {
        return view('works.index', [
            'works' => $this->content->sortedWorks(),
            'categories' => $this->content->categories(),
            'featuredColors' => $this->content->featuredColorMap(),
        ]);
    }

    public function worksShow(string $slug)
    {
        $work = $this->content->work($slug);
        abort_if(!$work, 404);

        return view('works.show', [
            'work' => $work,
            'featuredColors' => $this->content->featuredColorMap(),
        ]);
    }

    // ─── Pages (Markdown-driven) ────────────────────────────
    public function page(string $slug)
    {
        $page = $this->content->page($slug);
        abort_if(!$page, 404);

        return view('pages.show', ['page' => $page]);
    }

    // ─── Skills ─────────────────────────────────────────────
    public function skills()
    {
        return view('skills', [
            'skills' => $this->content->skills(),
            'tools' => $this->content->tools(),
            'skillCategories' => $this->content->skillCategories(),
            'featuredColors' => $this->content->featuredColorMap(),
        ]);
    }

    // ─── Likes ──────────────────────────────────────────────
    public function likes()
    {
        return view('likes', [
            'likes' => $this->content->likes(),
        ]);
    }

    // ─── About ──────────────────────────────────────────────
    public function about()
    {
        return $this->page('about');
    }
}
