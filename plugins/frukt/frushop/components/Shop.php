<?php namespace Frukt\Frushop\Components;

use Cms\Classes\ComponentBase;
use Frukt\Frushop\Models\Category;
use Frukt\Frushop\Models\Product;
use Frukt\Frushop\Models\Settings;

class Shop extends ComponentBase
{
    /**
     * Gets the details for the component
     */
    public function componentDetails()
    {
        return [
            'name'        => 'Магазин',
            'description' => 'Отображает категории и товары'
        ];
    }

    /**
     * Returns the properties provided by the component
     */
    public function defineProperties()
    {
        return [];
    }

    /**
     * Это переменные класса.
     * В методе onRun данным переременным присваиваются значения.
     * Данные методы, обозначенные тут именно таким образом, доступны в разметке компонента через SELF
     * Например: `{% for product in __SELF__.products %}`
     * Твиг, несмотря на то что выглядит как html, на самом деле php файл, и с помощью SELF
     * он обращается к переменной класса.
     * К переменным обозначенным тут можно обратиться только через SELF.
     * Но можно присвоить переменную дочернему паршалу, как тут:
     * `{% partial __SELF__~"::make_categories" categories = __SELF__.categories %}`
     * Мы переменной паршала `make_categories` в categories явно передали `__SELF__.categories`.
     * После чего в make_categories мы можем использовать просто - `categories`.
     *
     * А можно забить болт на всю эту хрень, явно передавать переменные в `onRender`:
     * `$this->page['categories'] = $this->categories` и у нас во всех паршалах компонента
     * будут доступны категории просто по обращению к categories.
     */
    public $categories;
    public $category;
    public $products;
    public $product;

    public function onRun()
    {
        if ($this->page->id == 'shop-index') {
            $isLoadJs = Settings::get('is_show_js', false);

            if ($isLoadJs) {
                $this->addJs('assets/js/test.js');
            }

            $this->categories = Category::active()->whereNULL('parent_id')->get();
        } elseif ($this->page->id == 'shop-category') {
            $this->category = Category::where('slug', $this->param('cat_slug'))
                ->active()->first();
            if (!$this->category) {
                return \Response::make($this->controller->run('404')
                    ->getContent(), 404);
            }

            $allChildrenAndSelfCategories = $this->category->getAllChildrenAndSelf();
            $arCategoriesId = array();
            foreach ($allChildrenAndSelfCategories as $item) {
                $arCategoriesId[] = $item->id;
            }
//            trace_log($arCategoriesId);

            $this->products = Product::whereHas('categories',
                function ($query) use ($arCategoriesId) {
                    $query->whereIn('category_id', $arCategoriesId);
                })->get();

            $this->page->breadcrumbs = $this->generateBreadcrumbs($this->category);

        } elseif ($this->page->id == 'shop-product') {
            $this->category = Category::where('slug', $this->param('cat_slug'))
                ->active()->first();
            if (!$this->category) {
                return \Response::make($this->controller->run('404')
                    ->getContent(), 404);
            }

            $this->product = Product::where('slug', $this->param('product_slug'))
                ->active()->first();
            if (!$this->product) {
                return \Response::make($this->controller->run('404')
                    ->getContent(), 404);
            }

            $this->page->breadcrumbs = $this->generateBreadcrumbs($this->category, $this->product);
        }
    }

    // @todo Разобраться чем отличаются onRun и onRender
    public function onRender()
    {
        //
    }

    private function generateBreadcrumbs($category, $product = false)
    {
        $arBreadcrumbs = array();

        $arBreadcrumbs[] = [
            'name' => 'Каталог',
            'link' => '/shop'
        ];

        $categories = $category->getParents();

        foreach ($categories as $cat) {
            $arBreadcrumbs[] = [
                'name' => $cat->title,
                'link' => '/shop/c/'.$cat->slug
            ];
        }

        if ($product) {
            $arBreadcrumbs[] = [
                'name' => $category->title,
                'link' => '/shop/c/'.$category->slug
            ];
            $arBreadcrumbs[] = [
                'name' => $product->title,
                'link' => false
            ];
        } else {
            $arBreadcrumbs[] = [
                'name' => $category->title,
                'link' => false
            ];
        }

        return $arBreadcrumbs;
    }
}















