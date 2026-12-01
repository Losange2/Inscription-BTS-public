<?php

namespace App\Command;

use App\Entity\Classe;
use App\Entity\Langue;
use App\Entity\Regime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:init-data', description: 'Crée les classes, régimes et langues s\'ils n\'existent pas')]
class InitReferenceDataCommand extends Command
{
    private const DATA = [
        Classe::class => ['SIO', 'MCO', 'NDRC', 'CG'],
        Regime::class => ['Externe', 'Interne', 'Demi-Pensionnaire'],
        Langue::class => ['Anglais', 'Espagnol', 'Allemand'],
    ];

    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $created = 0;

        foreach (self::DATA as $entityClass => $names) {
            $repo = $this->em->getRepository($entityClass);
            foreach ($names as $name) {
                if ($repo->findOneBy(['name' => $name]) === null) {
                    $entity = new $entityClass();
                    $entity->setName($name);
                    $this->em->persist($entity);
                    $created++;
                }
            }
        }

        $this->em->flush();
        $io->success("$created élément(s) créé(s).");

        return Command::SUCCESS;
    }
}