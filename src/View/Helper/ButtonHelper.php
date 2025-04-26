<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper;

/**
 * Button Helper
 */
class ButtonHelper extends Helper
{
    /**
     * List of helpers used by this helper
     *
     * @var array
     */
    protected array $helpers = [
        'Html' => ['className' => 'BootstrapUI.Html'],
        'Form' => ['className' => 'BootstrapUI.Form']
    ];

    /**
     * Renders a button
     * 
     * @param string $title Title
     * @param array|string $url URL
     * @param array $options Options
     * @return string HTML code
     */
    public function render(string $title, array|string $url, array $options = []): string
    {
        $options += [
            'method' => 'get',
            'variant' => 'secondary',
            'icon' => '',
            'size' => '',
            'style' => '',
            'confirm' => ''
        ];

        extract($options);

        // TODO: check options

        $options = [
            'class' => 'btn btn-' . $variant
        ];

        if ($style == 'compact') {
            $options['title'] = $title;
            $title = '';
        }

        if ($icon) {
            $title = $this->Html->icon($icon) . ' ' . h($title);
            $options['escape'] = false;
        }

        if ($size) {
            $options['class'] .= ' btn-' . $size;
        }

        if ($confirm) {
            $options['confirm'] = $confirm;
        }

        if ($method == 'post') {
            return $this->Form->postLink($title, $url, $options);
        } else {
            return $this->Html->link($title, $url, $options);
        }
    }

    /**
     * Renders a button link
     * 
     * @param string $title Title
     * @param array|string $url URL
     * @param array $options Options
     * @return string HTML code
     */
    public function link(string $title, array|string $url, array $options = []): string
    {
        return $this->render($title, $url, ['method' => 'get'] + $options);
    }

    /**
     * Renders a button post link
     * 
     * @param string $title Title
     * @param array|string $url URL
     * @param array $options Options
     * @return string HTML code
     */
    public function postLink(string $title, array|string $url, array $options = []): string
    {
        return $this->render($title, $url, ['method' => 'post'] + $options);
    }

    /**
     * Renders a create button
     * 
     * @param array|string $url URL
     * @return string HTML code
     */
    public function create(array|string $url, array $options = []): string
    {
        return $this->render(__d('admin', 'Create'), $url, $options + [
            'variant' => 'success',
            'icon' => 'plus-circle'
        ]);
    }

    /**
     * Renders an edit button
     * 
     * @param array|string $url URL
     * @return string HTML code
     */
    public function edit(array|string $url, array $options = []): string
    {
        return $this->render(__d('admin', 'Edit'), $url, $options + [
            'variant' => 'primary',
            'icon' => 'pencil'
        ]);
    }

    /**
     * Renders a delete button
     * 
     * @param array|string $url URL
     * @return string HTML code
     */
    public function delete(array|string $url, array $options = []): string
    {
        return $this->render(__d('admin', 'Delete'), $url, $options + [
            'method' => 'post',
            'variant' => 'danger',
            'icon' => 'trash',
            'confirm' => __d('admin', 'Are you sure you want to delete?')
        ]);
    }
}
