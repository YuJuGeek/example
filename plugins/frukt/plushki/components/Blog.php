<?php namespace Frukt\Plushki\Components;

use Cms\Classes\ComponentBase;
use Frukt\Plushki\Models\BlogPost;
use Frukt\Plushki\Models\BlogTag;

class Blog extends ComponentBase
{
    /**
     * Gets the details for the component
     */
    public function componentDetails()
    {
        return [
            'name' => 'Блог',
            'description' => 'Компонент'
        ];
    }

    /**
     * Returns the properties provided by the component
     */
    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        if ($this->page->id == 'blog-posts') {
            $this->addJs('themes/mogo/assets/js/postloader.js');
            $this->page->breadcrumbs = [
                ['name' => 'Блог']
            ];
            $this->page['posts'] = BlogPost::published()
                ->orderBy('published_at', 'desc')->paginate(2);
        } elseif ($this->page->id == 'blog-post') {
            $item = BlogPost::published()
                ->where('slug', $this->param('slug_post'))->first();
            if (!$item) {
                return \Response::make($this->controller->run('404')
                    ->getContent(), 404);
            }
            $this->page->breadcrumbs = [
                ['name' => 'Блог', 'link' => '/blog'],
                ['name' => $item->title]
            ];
        } elseif ($this->page->id == 'blog-tag') {
            $this->page['item'] = $item = BlogTag::where('slug', $this->param('tag_slug'))
                ->first();
            $this->page->breadcrumbs = [
                ['name' => 'Блог', 'link' => '/blog'],
                ['name' => '#'.$item->name]
            ];
        }
    }

    public function onLoadMore()
    {
        $posts = BlogPost::published()->orderBy('published_at', 'desc')
            ->paginate(2, post('page'));
        $nextpage = $posts->hasMorePages()? post('page') + 1 : 0;

        return [
            'partial' => $this->renderPartial($this."::make_posts", ['items' => $posts]),
            'loadmore' => $posts->hasMorePages(),
            'nextpage' => $nextpage
        ];
    }
}










