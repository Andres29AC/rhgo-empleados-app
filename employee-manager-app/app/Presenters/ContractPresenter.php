<?php

namespace App\Presenters;

class ContractPresenter extends Presenter
{
    /**
     * Devuelve el nombre del empleado formateado con badges si está eliminado.
     *
     * @return string
     */
    public function employeeDisplayName()
    {
        $employee = $this->entity->employee;

        if (!$employee) {
            return '<span class="text-danger">' . __('Deleted Employee') . '</span>';
        }

        $name = $employee->nombres . ' ' . $employee->apellidos;

        if ($employee->trashed()) {
            return $name . ' <span class="badge badge-warning py-0 px-2 ml-1" style="font-size:0.65rem;">' . __('Trash') . '</span>';
        }

        return $name;
    }

    /**
     * Devuelve el badge HTML de estado activo/inactivo.
     *
     * @return string
     */
    public function statusBadge()
    {
        if ($this->entity->activo) {
            return '<span class="badge badge-success px-3 py-1 font-weight-bold" style="border-radius: 30px; letter-spacing: 0.5px;">' . __('Current') . '</span>';
        }

        return '<span class="badge badge-secondary px-3 py-1 font-weight-bold" style="border-radius: 30px; letter-spacing: 0.5px;">' . __('Expired/Inactive') . '</span>';
    }

    /**
     * Devuelve la fecha de inicio formateada.
     *
     * @return string
     */
    public function formattedStartDate()
    {
        return $this->entity->fecha_inicio ? $this->entity->fecha_inicio->format('d/m/Y') : '-';
    }

    /**
     * Devuelve la fecha de fin formateada o "Indefinido".
     *
     * @return string
     */
    public function formattedEndDate()
    {
        return $this->entity->fecha_fin ? $this->entity->fecha_fin->format('d/m/Y') : __('Indefinite');
    }

    /**
     * Devuelve el nombre traducido del tipo de contrato.
     *
     * @return string
     */
    public function contractTypeDisplayName()
    {
        $contractTypes = [
            'Indefinite' => __('Indefinite'),
            'Temporal' => __('Temporal'),
            'By Project' => __('By Project'),
            'Part Time' => __('Part Time')
        ];

        return $contractTypes[$this->entity->tipo_contrato] ?? $this->entity->tipo_contrato;
    }

    /**
     * Retorna la clase CSS correspondiente al estado del contrato.
     *
     * @return string
     */
    public function badgeClass()
    {
        return $this->entity->activo ? 'badge-success' : 'badge-secondary';
    }

    /**
     * Retorna el texto del estado del contrato.
     *
     * @return string
     */
    public function statusText()
    {
        return $this->entity->activo ? __('Current') : __('Finished');
    }

    /**
     * Retorna la clase del icono representativo del contrato.
     *
     * @return string
     */
    public function iconClass()
    {
        return $this->entity->activo ? 'fa-file-signature' : 'fa-history';
    }

    /**
     * Retorna el badge HTML de fin de contrato (fecha o "Indefinido").
     *
     * @return string
     */
    public function endDateBadgeHtml()
    {
        if ($this->entity->activo) {
            return '<span class="badge badge-light-green px-2 py-1 font-weight-bold" style="font-size: 0.75rem; border-radius: 8px;">
                        <i class="far fa-calendar-check mr-1"></i>' . __('Indefinite') . '
                    </span>';
        }

        $endDateStr = $this->entity->fecha_fin ? $this->entity->fecha_fin->format('d/m/Y') : '-';
        return '<span class="badge badge-light-red px-2 py-1 font-weight-bold" style="font-size: 0.75rem; border-radius: 8px;">
                    <i class="far fa-calendar-times mr-1"></i>' . $endDateStr . '
                </span>';
    }
}
