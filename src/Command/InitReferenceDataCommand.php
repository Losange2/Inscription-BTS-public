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
    // entité => [nom du champ, valeurs]
    private const DATA = [
        Classe::class => ['libelle', ['SIO', 'MCO', 'NDRC', 'CG']],
        Regime::class => ['regime', ['Externe', 'Interne', 'Demi-Pensionnaire']],
        Langue::class => ['libelle', ['Anglais', 'Espagnol', 'Allemand']],
    ];

    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $created = 0;

        foreach (self::DATA as $entityClass => [$field, $values]) {
            $repo = $this->em->getRepository($entityClass);
            $setter = 'set' . ucfirst($field);

            foreach ($values as $value) {
                if ($repo->findOneBy([$field => $value]) === null) {
                    $entity = new $entityClass();
                    $entity->$setter($value);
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