<?php

namespace App\Command;

use App\Entity\Classe;
use App\Entity\Langue;
use App\Entity\Regime;
use App\Entity\TypeTransport;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:init-data', description: 'Crée les classes, régimes et langues s\'ils n\'existent pas')]
class InitReferenceDataCommand extends Command
{
    // entité => lignes ; chaque ligne = [suffixe getter/setter => valeur]
    private const DATA = [
        Classe::class => [
            ['Libelle' => 'SIO'],
            ['Libelle' => 'MCO'],
            ['Libelle' => 'NDRC'],
            ['Libelle' => 'CG'],
        ],
        Regime::class => [
            ['Regime' => 'Externe'],
            ['Regime' => 'Interne'],
            ['Regime' => 'Demi-Pensionnaire'],
        ],
        Langue::class => [
            ['Libelle' => 'Anglais',   'Lv' => 'LV1'],
            ['Libelle' => 'Espagnol',  'Lv' => 'LV1'],
            ['Libelle' => 'Allemand',  'Lv' => 'LV1'],
        ],
        TypeTransport::class => [
            ['Libelle' => 'Bus'],
            ['Libelle' => 'Train'],
            ['Libelle' => 'Voiture'],
        ],
    ];

    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $created = 0;

        foreach (self::DATA as $entityClass => $rows) {
            $existing = $this->em->getRepository($entityClass)->findAll();

            foreach ($rows as $row) {
                if ($this->exists($existing, $row)) {
                    continue;
                }

                $entity = new $entityClass();
                foreach ($row as $field => $value) {
                    $entity->{'set' . $field}($value);
                }
                $this->em->persist($entity);
                $created++;
            }
        }

        $this->em->flush();
        $io->success("$created élément(s) créé(s).");

        return Command::SUCCESS;
    }

    private function exists(array $entities, array $row): bool
    {
        foreach ($entities as $entity) {
            foreach ($row as $field => $value) {
                if ($entity->{'get' . $field}() !== $value) {
                    continue 2;
                }
            }
            return true;
        }

        return false;
    }
}