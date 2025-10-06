<?php

namespace App\Command;

use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:check-users',
    description: 'Affiche la liste des utilisateurs enregistrés',
)]
class CheckUsersCommand extends Command
{
    public function __construct(
        private UserRepository $userRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Liste des utilisateurs enregistrés');

        $users = $this->userRepository->findAll();

        if (empty($users)) {
            $io->warning('Aucun utilisateur trouvé dans la base de données.');
            return Command::SUCCESS;
        }

        $io->success(sprintf('Nombre d\'utilisateurs trouvés : %d', count($users)));

        $table = $io->createTable();
        $table->setHeaders(['ID', 'Email', 'Prénom', 'Nom', 'Date de création', 'Actif']);

        foreach ($users as $user) {
            $table->addRow([
                $user->getId(),
                $user->getEmail(),
                $user->getFirstName(),
                $user->getLastName(),
                $user->getCreatedAt()->format('d/m/Y H:i:s'),
                $user->isActive() ? 'Oui' : 'Non'
            ]);
        }

        $table->render();

        return Command::SUCCESS;
    }
}
