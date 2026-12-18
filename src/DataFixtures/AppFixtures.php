<?php

namespace App\DataFixtures;

use App\Entity\Intervention;
use App\Entity\Machine;
use App\Entity\Personne;
use App\Entity\Piece;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Factory\InterventionFactory;
use App\Factory\MachineFactory;
use App\Factory\PersonneFactory;
use App\Factory\PieceFactory;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }
    public function load(ObjectManager $manager): void
    {
        // Personnes
        $nadia = (new Personne())->setNom('Nadia')->setTelephone('0600000001');
        $karim = (new Personne())->setNom('Karim')->setTelephone('0600000002');
        $manager->persist($nadia);
        $manager->persist($karim);

        // Machines
        $a12 = (new Machine())->setSerie('A12')->setMarque('Lenovo')->setPersonne($nadia);
        $c19 = (new Machine())->setSerie('C19')->setMarque('HP')->setPersonne($nadia);
        $b07 = (new Machine())->setSerie('B07')->setMarque('Dell')->setPersonne($karim);
        $manager->persist($a12);
        $manager->persist($c19);
        $manager->persist($b07);

        // Pieces (this order gives the ids 1, 2, 3, 4)
        $ecran = (new Piece())->setNom('Ecran 14 pouces');
        $ssd = (new Piece())->setNom('Disque SSD 256 Go');
        $nappe = (new Piece())->setNom("Nappe d'écran");
        $batterie = (new Piece())->setNom('Batterie 45 Wh');
        $manager->persist($ecran);
        $manager->persist($ssd);
        $manager->persist($nappe);
        $manager->persist($batterie);

        // Interventions (this order gives the ids 1 to 5)
        $i1 = (new Intervention())->setDescription('Disque lent')->setStatut('clos')->setMachine($a12);
        $i1->addPiece($ssd);

        $i2 = (new Intervention())->setDescription('Ecran noir')->setStatut('recu')->setMachine($a12);
        $i2->addPiece($ecran);
        $i2->addPiece($nappe);

        $i3 = (new Intervention())->setDescription('Disque plein')->setStatut('clos')->setMachine($c19);
        $i3->addPiece($ssd);

        $i4 = (new Intervention())->setDescription('Batterie faible')->setStatut('clos')->setMachine($b07);
        $i4->addPiece($batterie);

        $i5 = (new Intervention())->setDescription('Clavier bloque')->setStatut('en_cours')->setMachine($c19);

        foreach ([$i1, $i2, $i3, $i4, $i5] as $intervention) {
            $manager->persist($intervention);
        }

        // Comptes de connexion
            $benevole = (new User())->setEmail('test@example.com')->setRoles([]);
            $benevole->setPassword($this->hasher->hashPassword($benevole, 'password'));
            $manager->persist($benevole);

            $technicien = (new User())->setEmail('technicien@example.com')->setRoles(['ROLE_TECHNICIEN']);
            $technicien->setPassword($this->hasher->hashPassword($technicien, 'password'));
            $manager->persist($technicien);
        // One single flush at the end
        $manager->flush();

        foreach (PersonneFactory::createMany(5) as $personne) {
            foreach (MachineFactory::createMany(2, ['personne' => $personne]) as $machine) {
                InterventionFactory::createMany(3, ['machine' => $machine]);
            }
        }

        PieceFactory::createMany(6);
    }
}