<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Recipe Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $description
 * @property string|null $ingredients
 * @property string|null $instructions
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $MODIFIED
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Vote[] $votes
 */
class Recipe extends Entity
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
        'title' => true,
        'description' => true,
        'ingredients' => true,
        'instructions' => true,
        'created' => true,
        'MODIFIED' => true,
        'user' => true,
        'votes' => true,
    ];
}
