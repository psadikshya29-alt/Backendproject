<?php

namespace App\Admin\Controllers;

use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Show;
use \App\Models\Orderitem;

class OrderItemController extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'OrderItem';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Orderitem());

        $grid->column('id', __('Id'));
        $grid->column('order_id', __('Order id'));
        $grid->column('menu_item_id', __('Menu item id'));
        $grid->column('name', __('Name'));
        $grid->column('qty', __('Qty'));
        $grid->column('unit_price', __('Unit price'));
        $grid->column('subtotal', __('Subtotal'));
        $grid->column('created_at', __('Created at'));
        $grid->column('updated_at', __('Updated at'));

        return $grid;
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     * @return Show
     */
    protected function detail($id)
    {
        $show = new Show(Orderitem::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('order_id', __('Order id'));
        $show->field('menu_item_id', __('Menu item id'));
        $show->field('name', __('Name'));
        $show->field('qty', __('Qty'));
        $show->field('unit_price', __('Unit price'));
        $show->field('subtotal', __('Subtotal'));
        $show->field('created_at', __('Created at'));
        $show->field('updated_at', __('Updated at'));

        return $show;
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        $form = new Form(new Orderitem());

        $form->number('order_id', __('Order id'));
        $form->number('menu_item_id', __('Menu item id'));
        $form->text('name', __('Name'));
        $form->number('qty', __('Qty'));
        $form->decimal('unit_price', __('Unit price'));
        $form->decimal('subtotal', __('Subtotal'));

        return $form;
    }
}
