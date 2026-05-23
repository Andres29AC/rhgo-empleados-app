<?php

namespace App\Presenters;

abstract class Presenter
{
    /**
     * The model instance being decorated.
     *
     * @var mixed
     */
    protected $entity;

    /**
     * Presenter constructor.
     *
     * @param  mixed  $entity
     */
    public function __construct($entity)
    {
        $this->entity = $entity;
    }

    /**
     * Dynamically retrieve properties on the presenter.
     *
     * @param  string  $property
     * @return mixed
     */
    public function __get($property)
    {
        if (method_exists($this, $property)) {
            return $this->{$property}();
        }

        return $this->entity->{$property};
    }
}
