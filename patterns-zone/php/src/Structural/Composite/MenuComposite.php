<?php

declare(strict_types=1);

namespace PatternsZone\Structural\Composite;

/**
 * Composite Pattern - Menu System.
 *
 * Allows building tree menu structures where each element
 * can be either a leaf or a container for other elements.
 */

// Base component
abstract class MenuComponent
{
    protected string $name;

    protected string $url;

    /** @var array<MenuComponent> */
    protected array $children = [];

    public function __construct(string $name, string $url = '#')
    {
        $this->name = $name;
        $this->url = $url;
    }

    abstract public function render(): string;

    abstract public function add(self $component): void;

    abstract public function remove(self $component): void;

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

// Leaf component - menu item
class MenuItem extends MenuComponent
{
    public function render(): string
    {
        return "<li><a href=\"{$this->url}\">{$this->name}</a></li>";
    }

    public function add(MenuComponent $component): void
    {
        throw new \Exception('Cannot add to a menu item');
    }

    public function remove(MenuComponent $component): void
    {
        throw new \Exception('Cannot remove from a menu item');
    }

    /**
     * @return array<MenuComponent>
     */
    public function getChildren(): array
    {
        return [];
    }
}

// Composite component - submenu
class MenuGroup extends MenuComponent
{
    public function render(): string
    {
        $html = '<li class="menu-group">';
        $html .= "<span class=\"menu-group-title\">{$this->name}</span>";
        $html .= '<ul class="submenu">';

        foreach ($this->children as $child) {
            $html .= $child->render();
        }

        $html .= '</ul></li>';

        return $html;
    }

    public function add(MenuComponent $component): void
    {
        $this->children[] = $component;
    }

    public function remove(MenuComponent $component): void
    {
        $this->children = array_filter($this->children, function ($child) use ($component) {
            return $child !== $component;
        });
    }

    /**
     * @return array<MenuComponent>
     */
    public function getChildren(): array
    {
        return $this->children;
    }
}

// Main menu
class MainMenu extends MenuComponent
{
    public function render(): string
    {
        $html = '<nav class="main-menu"><ul>';

        foreach ($this->children as $child) {
            $html .= $child->render();
        }

        $html .= '</ul></nav>';

        return $html;
    }

    public function add(MenuComponent $component): void
    {
        $this->children[] = $component;
    }

    public function remove(MenuComponent $component): void
    {
        $this->children = array_filter($this->children, function ($child) use ($component) {
            return $child !== $component;
        });
    }

    /**
     * @return array<MenuComponent>
     */
    public function getChildren(): array
    {
        return $this->children;
    }
}

// Menu factory
class MenuFactory
{
    public static function createMainMenu(): MainMenu
    {
        $mainMenu = new MainMenu('Main Menu');

        // Create the "Catalog" group
        $catalogGroup = new MenuGroup('Catalog');
        $catalogGroup->add(new MenuItem('Books', '/catalog/books'));
        $catalogGroup->add(new MenuItem('Electronics', '/catalog/electronics'));
        $catalogGroup->add(new MenuItem('Clothing', '/catalog/clothing'));

        // Create the "Account" group
        $accountGroup = new MenuGroup('Account');
        $accountGroup->add(new MenuItem('Profile', '/account/profile'));
        $accountGroup->add(new MenuItem('Orders', '/account/orders'));
        $accountGroup->add(new MenuItem('Wishlist', '/account/wishlist'));

        // Create the "Support" group
        $supportGroup = new MenuGroup('Support');
        $supportGroup->add(new MenuItem('FAQ', '/support/faq'));
        $supportGroup->add(new MenuItem('Contact', '/support/contact'));
        $supportGroup->add(new MenuItem('Returns', '/support/returns'));

        // Add groups to the main menu
        $mainMenu->add($catalogGroup);
        $mainMenu->add($accountGroup);
        $mainMenu->add($supportGroup);

        // Add standalone items
        $mainMenu->add(new MenuItem('Home', '/'));
        $mainMenu->add(new MenuItem('About', '/about'));
        $mainMenu->add(new MenuItem('Blog', '/blog'));

        return $mainMenu;
    }
}
