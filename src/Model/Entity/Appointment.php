<?php
declare(strict_types=1);

namespace App\Model\Entity;


use Cake\ORM\Entity;

/**
 * Appointment Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $patient_id
 * @property int $doctor_id
 * @property \Cake\I18n\Date $date
 * @property \Cake\I18n\Time $time
 * @property int $status
 * @property string $notes
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Patient $patient
 * @property \App\Model\Entity\Doctor $doctor
 */
class Appointment extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'patient_id' => true,
        'doctor_id' => true,
        'date' => true,
        'time' => true,
        'status' => true,
        'notes' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'patient' => true,
        'doctor' => true,
    ];

    // ✅ ADD THIS
    public static function getStatusOptions(): array
    {
        return [
            0 => 'Pending',
            1 => 'Confirmed',
            2 => 'Completed',
            3 => 'Cancelled',
        ];
    }
}
