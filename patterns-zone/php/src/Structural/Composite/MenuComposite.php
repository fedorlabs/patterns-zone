<?php

namespace PatternsZone\Structural\Composite;

/**
 * Composite Pattern - Menu System
 * 
 * Позволяет создавать древовидные структуры меню, где каждый элемент
 * может быть как листом, так и контейнером для других элементов.
 */

// Базовый компонент
abstract class MenuComponent
{
    protected string $name;
    protected string $url;
    protected array $children = [];

    public function __construct(string $name, string $url = '#')
    {
        $this->name = $name;
        $this->url = $url;
    }

    abstract public function render(): string;
    abstract public function add(MenuComponent $component): void;
    abstract public function remove(MenuComponent $component): void;
    abstract public function getChildren(): array;

    public function getName(): string
    {
        return $this->name;
    }

    public function getUrl(): string
    {
        return $this->url;
    }
}

// Листовой компонент - пункт меню
class MenuItem extends MenuComponent
{
    public function render(): string
    {
        return "<li><a href=\"{$this->url}\">{$this->name}</a></li>";
    }

    public function add(MenuComponent $component): void
    {
        throw new \Exception("Cannot add to a menu item");
    }

    public function remove(MenuComponent $component): void
    {
        throw new \Exception("Cannot remove from a menu item");
    }

    public function getChildren(): array
    {
        return [];
    }
}

// Композитный компонент - подменю
class MenuGroup extends MenuComponent
{
    public function render(): string
    {
        $html = "<li class=\"menu-group\">";
        $html .= "<span class=\"menu-group-title\">{$this->name}</span>";
        $html .= "<ul class=\"submenu\">";
        
        foreach ($this->children as $child) {
            $html .= $child->render();
        }
        
        $html .= "</ul></li>";
        return $html;
    }

    public function add(MenuComponent $component): void
    {
        $this->children[] = $component;
    }

    public function remove(MenuComponent $component): void
    {
        $this->children = array_filter($this->children, function($child) use ($component) {
            return $child !== $component;
        });
    }

    public function getChildren(): array
    {
        return $this->children;
    }
}

// Главное меню
class MainMenu extends MenuComponent
{
    public function render(): string
    {
        $html = "<nav class=\"main-menu\"><ul>";
        
        foreach ($this->children as $child) {
            $html .= $child->render();
        }
        
        $html .= "</ul></nav>";
        return $html;
    }

    public function add(MenuComponent $component): void
    {
        $this->children[] = $component;
    }

    public function remove(MenuComponent $component): void
    {
        $this->children = array_filter($this->children, function($child) use ($component) {
            return $child !== $component;
        });
    }

    public function getChildren(): array
    {
        return $this->children;
    }
}

// Фабрика для создания меню
class MenuFactory
{
    public static function createMainMenu(): MainMenu
    {
        $mainMenu = new MainMenu('Main Menu');

        // Создаем группу "Каталог"
        $catalogGroup = new MenuGroup('Каталог');
        $catalogGroup->add(new MenuItem('Книги', '/catalog/books'));
        $catalogGroup->add(new MenuItem('Электроника', '/catalog/electronics'));
        $catalogGroup->add(new MenuItem('Одежда', '/catalog/clothing'));

        // Создаем группу "Аккаунт"
        $accountGroup = new MenuGroup('Аккаунт');
        $accountGroup->add(new MenuItem('Профиль', '/account/profile'));
        $accountGroup->add(new MenuItem('Заказы', '/account/orders'));
        $accountGroup->add(new MenuItem('Избранное', '/account/wishlist'));

        // Создаем группу "Поддержка"
        $supportGroup = new MenuGroup('Поддержка');
        $supportGroup->add(new MenuItem('FAQ', '/support/faq'));
        $supportGroup->add(new MenuItem('Контакты', '/support/contact'));
        $supportGroup->add(new MenuItem('Возврат', '/support/returns'));

        // Добавляем группы в главное меню
        $mainMenu->add($catalogGroup);
        $mainMenu->add($accountGroup);
        $mainMenu->add($supportGroup);

        // Добавляем отдельные пункты
        $mainMenu->add(new MenuItem('Главная', '/'));
        $mainMenu->add(new MenuItem('О нас', '/about'));
        $mainMenu->add(new MenuItem('Блог', '/blog'));

        return $mainMenu;
    }
}



