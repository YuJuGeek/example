<?php namespace Frukt\Plushki\Components;

use Cms\Classes\ComponentBase;
use Frukt\Plushki\Models\Feedback as ModelFeedback;
use Input;

class Feedback extends ComponentBase
{
    /**
     * Gets the details for the component
     */
    public function componentDetails()
    {
        return [
            'name'        => 'Обращение',
            'description' => 'Пишите, мы ответим'
        ];
    }

    /**
     * Returns the properties provided by the component
     */
    public function defineProperties()
    {
        return [];
    }

    public function onFeedback()
    {
        $data = Input::all();
        tracelog('Form input data: ', [$data]);

        $feedback = new ModelFeedback();
        $feedback->fill($data);
        $feedback->save();

//        return [
//            '#feedbackForm' => '<div class="alert alert-success">Спасибо</div>'
//        ];

        \Mail::rawTo('admin@domain.tld', 'Сообщение поступило.
        <a href="https://winter.local/backend/frukt/plushki/feedbacks/update/'.$feedback->id.'">Прочесть</a>.');
        return [
            '#feedbackModalBody' => '<h3>Спасибо</h3>',
            '@#feedbackForm' => '<script>
                                    $("#feedbackModel").modal("show");
                                    $("#feedbackForm2")[0].reset(); //чтобы очищалась, но это неточно
                                </script>'
        ];
    }

//    public function onRun()
//    {
//        trace_log('Component loaded!');  // Проверьте system.log
//        $this->page['test'] = 'It works!';
//    }
}
