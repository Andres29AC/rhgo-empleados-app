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
        $contract = $this->entity->activeContract;
        return ($contract && $contract->fecha_inicio) ? $contract->fecha_inicio->format('d/m/Y') : '-';
    }

    /**
     * Get the formatted end date of employment.
     *
     * @return string
     */
    public function formattedEndDate()
    {
        $contract = $this->entity->activeContract;
        return ($contract && $contract->fecha_fin) ? $contract->fecha_fin->format('d/m/Y') : __('Current');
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
     * Get the localized contract type name.
     *
     * @return string
     */
    public function contractType()
    {
        $contract = $this->entity->activeContract;
        return $contract ? __($contract->tipo_contrato) : '-';
    }

    /**
     * Calcula la antigüedad y duración transcurrida del contrato activo.
     *
     * @return string
     */
    public function activeContractElapsedString()
    {
        $contract = $this->entity->activeContract;
        if (!$contract) {
            return '';
        }

        $start = \Carbon\Carbon::parse($contract->fecha_inicio);
        $now = \Carbon\Carbon::now();
        $elapsed = $start->diff($now);

        $parts = [];
        if ($elapsed->y > 0) {
            $parts[] = $elapsed->y . ' ' . ($elapsed->y == 1 ? __('year') : __('years'));
        }
        if ($elapsed->m > 0) {
            $parts[] = $elapsed->m . ' ' . ($elapsed->m == 1 ? __('month') : __('months'));
        }
        if ($elapsed->d > 0 || empty($parts)) {
            $parts[] = $elapsed->d . ' ' . ($elapsed->d == 1 ? __('day') : __('days'));
        }

        return implode(', ', $parts);
    }

    /**
     * Obtiene los metadatos de expiración del contrato (porcentaje, días restantes, nivel de urgencia).
     *
     * @return array|null
     */
    public function activeContractExpirationDetails()
    {
        $contract = $this->entity->activeContract;
        if (!$contract || !$contract->fecha_fin) {
            return null;
        }

        $start = \Carbon\Carbon::parse($contract->fecha_inicio);
        $end = \Carbon\Carbon::parse($contract->fecha_fin);
        $now = \Carbon\Carbon::now();

        $totalDays = $start->diffInDays($end);

        if ($now->greaterThan($end)) {
            return [
                'percentage' => 100,
                'label' => __('Expired'),
                'is_near_expiration' => true,
                'badge_class' => 'badge-danger'
            ];
        }

        $elapsedDays = $start->diffInDays($now);
        $percentage = $totalDays > 0 ? min(100, round(($elapsedDays / $totalDays) * 100)) : 100;
        $remainingDays = $now->diffInDays($end);

        return [
            'percentage' => $percentage,
            'label' => __('Expires in') . ' ' . $remainingDays . ' ' . ($remainingDays == 1 ? __('day') : __('days')),
            'is_near_expiration' => $remainingDays <= 30,
            'badge_class' => ($remainingDays <= 30) ? 'badge-warning text-dark' : 'badge-primary'
        ];
    }
}
