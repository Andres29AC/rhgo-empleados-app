<?php

namespace App\Presenters;

class EmployeePresenter extends Presenter
{
    /**
     * Get the employee's full name.
     *
     * @return string
     */
    public function fullName()
    {
        return $this->entity->nombres . ' ' . $this->entity->apellidos;
    }

    /**
     * Get the HTML badge for the employee's status.
     *
     * @return string
     */
    public function statusBadge()
    {
        if ($this->entity->activo) {
            return '<span class="badge badge-success px-3 py-1 font-weight-bold" style="border-radius: 30px; letter-spacing: 0.5px;">' . __('Active') . '</span>';
        }

        return '<span class="badge badge-secondary px-3 py-1 font-weight-bold" style="border-radius: 30px; letter-spacing: 0.5px;">' . __('Inactive') . '</span>';
    }

    /**
     * Get the formatted start date of employment.
     *
     * @return string
     */
    public function formattedStartDate()
    {
        return $this->entity->fecha_inicio ? $this->entity->fecha_inicio->format('d/m/Y') : '-';
    }

    /**
     * Get the formatted end date of employment.
     *
     * @return string
     */
    public function formattedEndDate()
    {
        return $this->entity->fecha_fin ? $this->entity->fecha_fin->format('d/m/Y') : '-';
    }

    /**
     * Get the formatted birth date.
     *
     * @return string
     */
    public function formattedBirthDate()
    {
        return $this->entity->fecha_nacimiento ? $this->entity->fecha_nacimiento->format('d/m/Y') : '-';
    }

    /**
     * Get the URL for the employee's avatar image.
     *
     * @return string|null
     */
    public function avatarUrl()
    {
        return $this->entity->avatar_url ?? null;
    }

    /**
     * Get the localized contract type name.
     *
     * @return string
     */
    public function contractType()
    {
        return __($this->entity->tipo_contrato);
    }
}
