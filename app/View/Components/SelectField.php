<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SelectField extends Component
{
    public $label;
    public $name;
    public $options;
    public $value;
    public $required;
    public $error;
    public $col;
    public $data_id;

    /**
     * Create a new component instance.
     */
    public function __construct($label, $name, $options = [], $value = "", $required = false, $error = null, $data_id = "", $col= 12)
    {
        $this->label = $label;
        $this->name = $name;
        $this->options = $options;
        $this->value = $value;
        $this->required = $required;
        $this->error = $error;
        $this->col = $col;
        $this->data_id = $data_id;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.select-field');
    }
}
