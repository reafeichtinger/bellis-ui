<?php

namespace Bellis;

use Arr;
use Bellis\Console\Commands\BellisInstallCommand;
use Bellis\View\Components\Accordion;
use Bellis\View\Components\Alert;
use Bellis\View\Components\Avatar;
use Bellis\View\Components\Badge;
use Bellis\View\Components\Breadcrumbs;
use Bellis\View\Components\Button;
use Bellis\View\Components\Calendar;
use Bellis\View\Components\Card;
use Bellis\View\Components\Carousel;
use Bellis\View\Components\Chart;
use Bellis\View\Components\Checkbox;
use Bellis\View\Components\Choices;
use Bellis\View\Components\ChoicesOffline;
use Bellis\View\Components\Code;
use Bellis\View\Components\Collapse;
use Bellis\View\Components\Colorpicker;
use Bellis\View\Components\DatePicker;
use Bellis\View\Components\DateTime;
use Bellis\View\Components\Diff;
use Bellis\View\Components\Drawer;
use Bellis\View\Components\Dropdown;
use Bellis\View\Components\Editor;
use Bellis\View\Components\Errors;
use Bellis\View\Components\File;
use Bellis\View\Components\Form;
use Bellis\View\Components\Group;
use Bellis\View\Components\Header;
use Bellis\View\Components\Hr;
use Bellis\View\Components\Icon;
use Bellis\View\Components\ImageGallery;
use Bellis\View\Components\ImageLibrary;
use Bellis\View\Components\Input;
use Bellis\View\Components\Kbd;
use Bellis\View\Components\ListItem;
use Bellis\View\Components\Loading;
use Bellis\View\Components\Main;
use Bellis\View\Components\Markdown;
use Bellis\View\Components\Menu;
use Bellis\View\Components\MenuItem;
use Bellis\View\Components\MenuSeparator;
use Bellis\View\Components\MenuSub;
use Bellis\View\Components\MenuTitle;
use Bellis\View\Components\Modal;
use Bellis\View\Components\Nav;
use Bellis\View\Components\Pagination;
use Bellis\View\Components\Password;
use Bellis\View\Components\Pin;
use Bellis\View\Components\Popover;
use Bellis\View\Components\Progress;
use Bellis\View\Components\ProgressRadial;
use Bellis\View\Components\Radio;
use Bellis\View\Components\Range;
use Bellis\View\Components\Rating;
use Bellis\View\Components\Select;
use Bellis\View\Components\SelectGroup;
use Bellis\View\Components\Signature;
use Bellis\View\Components\Spotlight;
use Bellis\View\Components\Stat;
use Bellis\View\Components\Step;
use Bellis\View\Components\Steps;
use Bellis\View\Components\Swap;
use Bellis\View\Components\Tab;
use Bellis\View\Components\Table;
use Bellis\View\Components\Tabs;
use Bellis\View\Components\Tags;
use Bellis\View\Components\Textarea;
use Bellis\View\Components\ThemeToggle;
use Bellis\View\Components\TimelineItem;
use Bellis\View\Components\Toast;
use Bellis\View\Components\Toggle;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BellisServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     */
    public function boot(): void
    {
        $this->registerComponents();
        $this->registerBladeDirectives();

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Publishing is only necessary when using the CLI.
        if ($this->app->runningInConsole()) {
            $this->bootForConsole();
        }
    }

    public function registerComponents()
    {
        // Just rename <x-icon> provided by BladeUI Icons to <x-svg> to not collide with ours
        Blade::component('BladeUI\Icons\Components\Icon', 'svg');

        // Blade
        Blade::component('accordion', Accordion::class);
        Blade::component('alert', Alert::class);
        Blade::component('avatar', Avatar::class);
        Blade::component('badge', Badge::class);
        Blade::component('breadcrumbs', Breadcrumbs::class);
        Blade::component('button', Button::class);
        Blade::component('calendar', Calendar::class);
        Blade::component('card', Card::class);
        Blade::component('chart', Chart::class);
        Blade::component('checkbox', Checkbox::class);
        Blade::component('choices', Choices::class);
        Blade::component('choices-offline', ChoicesOffline::class);
        Blade::component('code', Code::class);
        Blade::component('collapse', Collapse::class);
        Blade::component('colorpicker', Colorpicker::class);
        Blade::component('datepicker', DatePicker::class);
        Blade::component('datetime', DateTime::class);
        Blade::component('diff', Diff::class);
        Blade::component('drawer', Drawer::class);
        Blade::component('dropdown', Dropdown::class);
        Blade::component('editor', Editor::class);
        Blade::component('errors', Errors::class);
        Blade::component('file', File::class);
        Blade::component('form', Form::class);
        Blade::component('select-group', SelectGroup::class);
        Blade::component('header', Header::class);
        Blade::component('hr', Hr::class);
        Blade::component('icon', Icon::class);
        Blade::component('image-gallery', ImageGallery::class);
        Blade::component('image-library', ImageLibrary::class);
        Blade::component('input', Input::class);
        Blade::component('kbd', Kbd::class);
        Blade::component('list-item', ListItem::class);
        Blade::component('loading', Loading::class);
        Blade::component('markdown', Markdown::class);
        Blade::component('modal', Modal::class);
        Blade::component('menu', Menu::class);
        Blade::component('menu-item', MenuItem::class);
        Blade::component('menu-separator', MenuSeparator::class);
        Blade::component('menu-sub', MenuSub::class);
        Blade::component('menu-title', MenuTitle::class);
        Blade::component('main', Main::class);
        Blade::component('nav', Nav::class);
        Blade::component('pagination', Pagination::class);
        Blade::component('password', Password::class);
        Blade::component('pin', Pin::class);
        Blade::component('popover', Popover::class);
        Blade::component('progress', Progress::class);
        Blade::component('progress-radial', ProgressRadial::class);
        Blade::component('radio', Radio::class);
        Blade::component('group', Group::class);
        Blade::component('range', Range::class);
        Blade::component('rating', Rating::class);
        Blade::component('select', Select::class);
        Blade::component('signature', Signature::class);
        Blade::component('spotlight', Spotlight::class);
        Blade::component('stat', Stat::class);
        Blade::component('steps', Steps::class);
        Blade::component('step', Step::class);
        Blade::component('swap', Swap::class);
        Blade::component('table', Table::class);
        Blade::component('tab', Tab::class);
        Blade::component('tabs', Tabs::class);
        Blade::component('tags', Tags::class);
        Blade::component('textarea', Textarea::class);
        Blade::component('timeline-item', TimelineItem::class);
        Blade::component('theme-toggle', ThemeToggle::class);
        Blade::component('toast', Toast::class);
        Blade::component('toggle', Toggle::class);
        Blade::component('carousel', Carousel::class);
    }

    public function registerBladeDirectives(): void
    {
        $this->registerScopeDirective();
    }

    public function registerScopeDirective(): void
    {
        /**
         * All credits from this blade directive goes to Konrad Kalemba.
         * Just copied and modified for my very specific use case.
         *
         * https://github.com/konradkalemba/blade-components-scoped-slots
         */
        Blade::directive('scope', function ($expression) {
            // Split the expression by `top-level` commas (not in parentheses)
            $directiveArguments = preg_split("/,(?![^\(\(]*[\)\)])/", $expression);
            $directiveArguments = array_map('trim', $directiveArguments);

            [$name, $functionArguments] = $directiveArguments;

            // Build function "uses" to inject extra external variables
            $uses = Arr::except(array_flip($directiveArguments), [$name, $functionArguments]);
            $uses = array_flip($uses);
            array_push($uses, '$__env');
            array_push($uses, '$__bladeCompiler');
            $uses = implode(',', $uses);

            /**
             *  Slot names can`t contains dot , eg: `user.city`.
             *  So we convert `user.city` to `user___city`
             *
             *  Later, on component it will be replaced back.
             */
            $name = str_replace('.', '___', $name);

            return "<?php \$__bladeCompiler = \$__bladeCompiler ?? null; \$loop = null; \$__env->slot({$name}, function({$functionArguments}) use ({$uses}) { \$loop = (object) \$__env->getLoopStack()[0] ?>";
        });

        Blade::directive('endscope', function () {
            return '<?php }); ?>';
        });
    }

    /**
     * Register any package services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/bellis-ui.php', 'bellis-ui');

        // Register the service the package provides.
        $this->app->singleton('bellis', function ($app) {
            return new Bellis;
        });
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return ['bellis'];
    }

    /**
     * Console-specific booting.
     */
    protected function bootForConsole(): void
    {
        // Publishing the configuration file.
        $this->publishes([
            __DIR__ . '/../config/bellis-ui.php' => config_path('bellis-ui.php'),
        ], 'bellis-ui.config');

        $this->commands([BellisInstallCommand::class]);
    }
}
