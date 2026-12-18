<?php

namespace App\Factory;

use App\Entity\Intervention;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Intervention>
 */
final class InterventionFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Intervention::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
        {
            return [
                'description' => self::faker()->randomElement([
                    'Ecran fissuré', 'Clavier usé', 'Port USB mort', 'Surchauffe',
                    'Ventilateur bruyant', 'Wi-Fi instable', 'Charnière cassée', 'Ne démarre plus',
                ]),
                'machine' => MachineFactory::new(),
                'statut' => self::faker()->randomElement(['recu', 'en_cours', 'clos']),
            ];
        }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Intervention $intervention): void {})
        ;
    }
}
