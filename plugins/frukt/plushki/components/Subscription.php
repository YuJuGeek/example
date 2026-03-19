<?php namespace Frukt\Plushki\Components;

use Cms\Classes\ComponentBase;
use Validator;
use ValidationException;

class Subscription extends ComponentBase
{
    /**
     * Gets the details for the component
     */
    public function componentDetails()
    {
        return [
            'name'        => 'Подписка на рассылку',
            'description' => 'Форма подписки на рассылку'
        ];
    }

    /**
     * Returns the properties provided by the component
     */
    public function defineProperties()
    {
        return [];
    }

    public function onSendSubscriber()
    {
        $data = post();

        $rules = [
            'email' => 'required|email|unique:frukt_plushki_subscribers'
        ];

        $messages = [
            'email.required' => 'Необходим email',
            'email.email' => 'Введите email',
            'email.unique' => 'Вы уже подписаны',
        ];

        $validator = Validator::make($data, $rules, $messages);

        if($validator->fails()) {
            throw new ValidationException($validator);
        }

        $subscriber = new Subscriber();
        $subscriber->email = post['email'];
        $subscriber->save();

        return [
            'subscription' => '<div class="alert alert-success">Спасибо за подписку!</div>'
        ];

    }
}











