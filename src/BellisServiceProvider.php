<?php

namespace Bellis;

use Arr;
use Bellis\Console\Commands\BellisInstallCommand;
use Bellis\View\Components\Bellis\Accordion;
use Bellis\View\Components\Bellis\Alert;
use Bellis\View\Components\Bellis\Avatar;
use Bellis\View\Components\Bellis\Badge;
use Bellis\View\Components\Bellis\Breadcrumbs;
use Bellis\View\Components\Bellis\Button;
use Bellis\View\Components\Bellis\Calendar;
use Bellis\View\Components\Bellis\Card;
use Bellis\View\Components\Bellis\Carousel;
use Bellis\View\Components\Bellis\Chart;
use Bellis\View\Components\Bellis\Checkbox;
use Bellis\View\Components\Bellis\Choices;
use Bellis\View\Components\Bellis\ChoicesOffline;
use Bellis\View\Components\Bellis\Code;
use Bellis\View\Components\Bellis\Collapse;
use Bellis\View\Components\Bellis\DatePicker;
use Bellis\View\Components\Bellis\Diff;
use Bellis\View\Components\Bellis\Divider;
use Bellis\View\Components\Bellis\Dock;
use Bellis\View\Components\Bellis\DockItem;
use Bellis\View\Components\Bellis\Dropdown;
use Bellis\View\Components\Bellis\Editor;
use Bellis\View\Components\Bellis\Fab;
use Bellis\View\Components\Bellis\FabItem;
use Bellis\View\Components\Bellis\Form;
use Bellis\View\Components\Bellis\Group;
use Bellis\View\Components\Bellis\H1;
use Bellis\View\Components\Bellis\H2;
use Bellis\View\Components\Bellis\H3;
use Bellis\View\Components\Bellis\H4;
use Bellis\View\Components\Bellis\H5;
use Bellis\View\Components\Bellis\H6;
use Bellis\View\Components\Bellis\Header;
use Bellis\View\Components\Bellis\Hr;
use Bellis\View\Components\Bellis\Icon;
use Bellis\View\Components\Bellis\ImageGallery;
use Bellis\View\Components\Bellis\ImageLibrary;
use Bellis\View\Components\Bellis\Input;
use Bellis\View\Components\Bellis\InputColor;
use Bellis\View\Components\Bellis\InputDate;
use Bellis\View\Components\Bellis\InputDatetime;
use Bellis\View\Components\Bellis\InputEmail;
use Bellis\View\Components\Bellis\InputFile;
use Bellis\View\Components\Bellis\InputNumber;
use Bellis\View\Components\Bellis\InputPassword;
use Bellis\View\Components\Bellis\InputSearch;
use Bellis\View\Components\Bellis\InputTel;
use Bellis\View\Components\Bellis\InputTime;
use Bellis\View\Components\Bellis\InputUrl;
use Bellis\View\Components\Bellis\Kbd;
use Bellis\View\Components\Bellis\Layout;
use Bellis\View\Components\Bellis\ListItem;
use Bellis\View\Components\Bellis\Loading;
use Bellis\View\Components\Bellis\Main;
use Bellis\View\Components\Bellis\Markdown;
use Bellis\View\Components\Bellis\Menu;
use Bellis\View\Components\Bellis\MenuItem;
use Bellis\View\Components\Bellis\MenuSub;
use Bellis\View\Components\Bellis\MenuTitle;
use Bellis\View\Components\Bellis\MockupBrowser;
use Bellis\View\Components\Bellis\MockupCode;
use Bellis\View\Components\Bellis\Modal;
use Bellis\View\Components\Bellis\Navbar;
use Bellis\View\Components\Bellis\Pagination;
use Bellis\View\Components\Bellis\Pin;
use Bellis\View\Components\Bellis\Popover;
use Bellis\View\Components\Bellis\Progress;
use Bellis\View\Components\Bellis\ProgressRadial;
use Bellis\View\Components\Bellis\Radio;
use Bellis\View\Components\Bellis\Range;
use Bellis\View\Components\Bellis\Rating;
use Bellis\View\Components\Bellis\Resizable;
use Bellis\View\Components\Bellis\Select;
use Bellis\View\Components\Bellis\SelectGroup;
use Bellis\View\Components\Bellis\Signature;
use Bellis\View\Components\Bellis\Spotlight;
use Bellis\View\Components\Bellis\Stat;
use Bellis\View\Components\Bellis\Step;
use Bellis\View\Components\Bellis\Steps;
use Bellis\View\Components\Bellis\Swap;
use Bellis\View\Components\Bellis\Tab;
use Bellis\View\Components\Bellis\Table;
use Bellis\View\Components\Bellis\Tabs;
use Bellis\View\Components\Bellis\Tags;
use Bellis\View\Components\Bellis\Textarea;
use Bellis\View\Components\Bellis\ThemeToggle;
use Bellis\View\Components\Bellis\TimelineItem;
use Bellis\View\Components\Bellis\Toast;
use Bellis\View\Components\Bellis\Toc;
use Bellis\View\Components\Bellis\Toggle;
use Bellis\View\Components\Bellis\ToggleIcon;
use Bellis\View\Components\Bellis\Validation;
use Bellis\View\Components\Bellis\ValidationGroup;
use Bellis\View\Support\CTagBladeCompiler;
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
        Blade::component('bellis.accordion', Accordion::class);
        Blade::component('bellis.alert', Alert::class);
        Blade::component('bellis.avatar', Avatar::class);
        Blade::component('bellis.badge', Badge::class);
        Blade::component('bellis.breadcrumbs', Breadcrumbs::class);
        Blade::component('bellis.button', Button::class);
        Blade::component('bellis.calendar', Calendar::class);
        Blade::component('bellis.card', Card::class);
        Blade::component('bellis.carousel', Carousel::class);
        Blade::component('bellis.chart', Chart::class);
        Blade::component('bellis.checkbox', Checkbox::class);
        Blade::component('bellis.choices-offline', ChoicesOffline::class);
        Blade::component('bellis.choices', Choices::class);
        Blade::component('bellis.code', Code::class);
        Blade::component('bellis.collapse', Collapse::class);
        Blade::component('bellis.datepicker', DatePicker::class);
        Blade::component('bellis.diff', Diff::class);
        Blade::component('bellis.divider', Divider::class);
        Blade::component('bellis.dock-item', DockItem::class);
        Blade::component('bellis.dock', Dock::class);
        Blade::component('bellis.dropdown', Dropdown::class);
        Blade::component('bellis.editor', Editor::class);
        Blade::component('bellis.fab-item', FabItem::class);
        Blade::component('bellis.fab', Fab::class);
        Blade::component('bellis.form', Form::class);
        Blade::component('bellis.group', Group::class);
        Blade::component('bellis.h1', H1::class);
        Blade::component('bellis.h2', H2::class);
        Blade::component('bellis.h3', H3::class);
        Blade::component('bellis.h4', H4::class);
        Blade::component('bellis.h5', H5::class);
        Blade::component('bellis.h6', H6::class);
        Blade::component('bellis.header', Header::class);
        Blade::component('bellis.hr', Hr::class);
        Blade::component('bellis.icon', Icon::class);
        Blade::component('bellis.image-gallery', ImageGallery::class);
        Blade::component('bellis.image-library', ImageLibrary::class);
        Blade::component('bellis.input-color', InputColor::class);
        Blade::component('bellis.input-date', InputDate::class);
        Blade::component('bellis.input-datetime', InputDatetime::class);
        Blade::component('bellis.input-email', InputEmail::class);
        Blade::component('bellis.input-file', InputFile::class);
        Blade::component('bellis.input-number', InputNumber::class);
        Blade::component('bellis.input-password', InputPassword::class);
        Blade::component('bellis.input-search', InputSearch::class);
        Blade::component('bellis.input-tel', InputTel::class);
        Blade::component('bellis.input-time', InputTime::class);
        Blade::component('bellis.input-url', InputUrl::class);
        Blade::component('bellis.input', Input::class);
        Blade::component('bellis.kbd', Kbd::class);
        Blade::component('bellis.layout', Layout::class);
        Blade::component('bellis.list-item', ListItem::class);
        Blade::component('bellis.loading', Loading::class);
        Blade::component('bellis.main', Main::class);
        Blade::component('bellis.markdown', Markdown::class);
        Blade::component('bellis.menu-item', MenuItem::class);
        Blade::component('bellis.menu-sub', MenuSub::class);
        Blade::component('bellis.menu-title', MenuTitle::class);
        Blade::component('bellis.menu', Menu::class);
        Blade::component('bellis.mockup-browser', MockupBrowser::class);
        Blade::component('bellis.mockup-code', MockupCode::class);
        Blade::component('bellis.modal', Modal::class);
        Blade::component('bellis.navbar', Navbar::class);
        Blade::component('bellis.pagination', Pagination::class);
        Blade::component('bellis.pin', Pin::class);
        Blade::component('bellis.popover', Popover::class);
        Blade::component('bellis.progress-radial', ProgressRadial::class);
        Blade::component('bellis.progress', Progress::class);
        Blade::component('bellis.radio', Radio::class);
        Blade::component('bellis.range', Range::class);
        Blade::component('bellis.rating', Rating::class);
        Blade::component('bellis.resizable', Resizable::class);
        Blade::component('bellis.select-group', SelectGroup::class);
        Blade::component('bellis.select', Select::class);
        Blade::component('bellis.signature', Signature::class);
        Blade::component('bellis.spotlight', Spotlight::class);
        Blade::component('bellis.stat', Stat::class);
        Blade::component('bellis.step', Step::class);
        Blade::component('bellis.steps', Steps::class);
        Blade::component('bellis.swap', Swap::class);
        Blade::component('bellis.tab', Tab::class);
        Blade::component('bellis.table', Table::class);
        Blade::component('bellis.tabs', Tabs::class);
        Blade::component('bellis.tags', Tags::class);
        Blade::component('bellis.textarea', Textarea::class);
        Blade::component('bellis.theme-toggle', ThemeToggle::class);
        Blade::component('bellis.timeline-item', TimelineItem::class);
        Blade::component('bellis.toc', Toc::class);
        Blade::component('bellis.toast', Toast::class);
        Blade::component('bellis.toggle', Toggle::class);
        Blade::component('bellis.toggle-icon', ToggleIcon::class);
        Blade::component('bellis.validation-group', ValidationGroup::class);
        Blade::component('bellis.validation', Validation::class);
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

            return "<?php 
                \$__bladeCompiler = \$__bladeCompiler ?? null; 
                \$__env->slot({$name}, function({$functionArguments}) use ({$uses}) {
                    \$loop = (isset(\$__env->getLoopStack()[0])) ? (object) \$__env->getLoopStack()[0] : null; 
            ?>";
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

        // Use custom BladeCompiler to support <c-xxx /> tags
        $this->app->singleton('blade.compiler', function ($app) {
            return new CTagBladeCompiler($app['files'], $app['config']['view.compiled']);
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
