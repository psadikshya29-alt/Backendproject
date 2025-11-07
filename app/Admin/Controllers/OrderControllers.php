<?php

namespace App\Admin\Controllers;

use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Show;
use \App\Models\Order;

class OrderControllers extends AdminController
{
    /**
     * Title for current resource.
     *
     * @var string
     */
    protected $title = 'Order';

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $grid = new Grid(new Order());

        $grid->column('id', __('Id'));
        $grid->column('user_id', __('User id'));
        $grid->column('restaurant_id', __('Restaurant id'));
        $grid->column('status', __('Status'));
        $grid->column('payment_method', __('Payment method'));
        $grid->column('payment_status', __('Payment status'));
        $grid->column('total_amount', __('Total amount'));
        $grid->column('delivery_address', __('Delivery address'));
        $grid->column('phone', __('Phone'));
        $grid->column('notes', __('Notes'));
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
        $show = new Show(Order::findOrFail($id));

        $show->field('id', __('Id'));
        $show->field('user_id', __('User id'));
        $show->field('restaurant_id', __('Restaurant id'));
        $show->field('status', __('Status'));
        $show->field('payment_method', __('Payment method'));
        $show->field('payment_status', __('Payment status'));
        $show->field('total_amount', __('Total amount'));
        $show->field('delivery_address', __('Delivery address'));
        $show->field('phone', __('Phone'));
        $show->field('notes', __('Notes'));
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
        $form = new Form(new Order());

        $form->number('user_id', __('User id'));
        $form->number('restaurant_id', __('Restaurant id'));
        $form->text('status', __('Status'))->default('pending');
        $form->text('payment_method', __('Payment method'))->default('cash');
        $form->text('payment_status', __('Payment status'))->default('unpaid');
        $form->decimal('total_amount', __('Total amount'))->default(0.00);
        $form->text('delivery_address', __('Delivery address'));
        $form->phonenumber('phone', __('Phone'));
        $form->textarea('notes', __('Notes'));

        return $form;
    }
}
