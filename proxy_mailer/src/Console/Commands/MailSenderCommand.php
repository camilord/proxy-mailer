<?php
/**
 * TA Portal
 * Copyright 2022
 * Generated in PhpStorm.
 * Developer: Camilo Lozano III - www.camilord.com
 *                              - github.com/camilord
 *                              - linkedin.com/in/camilord
 *
 * taportal - KiwiListDailyTaskCommand.php
 * Username: Camilo
 * Date: 8/02/2021
 * Time: 4:58 PM
 */

namespace App\Console\Commands;

use App\Console\BaseCommand;
use App\Console\CommandInterface;
use App\Entity\Account;
use App\Mailbox\Mailbox;
use App\Utils\Mailer;
use camilord\utilus\Data\ArrayUtilus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Class MailSenderCommand
 * @package App\Console\Commands
 */
#[AsCommand(name: 'app:mail_sender')]
class MailSenderCommand extends BaseCommand implements CommandInterface
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
        parent::__construct();
        $this->setConnection($em->getConnection());
        $this->setEntityManager($em);
        $this->init();
    }
    
    /**
     *  configure command
     */
    public function configure()
    {
        parent::configure();

        $this->setName('app:mail_sender')
            ->setDescription('Send emails from the mailbox queue')
            ->setHelp('Send emails from the mailbox queue')
            ->setDefinition([
                //new InputOption('log-file', '', InputOption::VALUE_REQUIRED, 'auth log file location'),
                //new InputOption('full-scan', '', InputOption::VALUE_OPTIONAL, 'full scan on auth log file or scan the last x lines (param --lines)'),
                //new InputOption('lines', '', InputOption::VALUE_OPTIONAL, 'number of lines to be scan if its not full scan'),
            ]);
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int|mixed
     * @throws \Doctrine\DBAL\Exception
     */
    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        echo "Executing Proxy Mail Sender:\n";
        echo "===============================\n";

        // =========================

        $mailbox = new Mailbox($this->getEntityManager());
        
        /**
         * 5 emails to be sent per interval
         * recommended interval 2mins
         */
        $emails = $mailbox->get_unsent_mails(5);

        if (ArrayUtilus::haveData($emails))
        {
            $repo = $this->getEntityManager()->getRepository(Account::class);

            echo "Sending email(s):\n";
            foreach($emails as $email)
            {
                $account_id = (int)$email['account_id'];
                $account = $repo->find($account_id);

                if (!$account) {
                    continue;
                }

                $mailer = new Mailer($account);

                $mail_id = (int)$email['id'];
                $recipient = $email['recipient'];
                $subject = $email['subject'];
                $message = $email['message'];
                $attempts = (int)$email['attempts'];
                $cc = $email['cc'];
                $bcc = $email['bcc'];

                echo "\t -> Sending email to {$recipient} ... ";
                $result = $mailer->send(
                    $recipient, $subject, $message,
                    null, $cc, $bcc
                );

                if ($result) {
                    echo "\t -> Sent\n";
                    $mailbox->mark_sent($mail_id);
                } else {
                    $attempts++;
                    echo "\t -> Fail (attempt {$attempts})\n";
                    $mailbox->set_attempts($mail_id, $attempts);
                }
                
                unset($mailer);
            }
        } else {
            echo "\n\t No queued email(s)...\n";
        }
        echo "\n ----===[ EXECUTION DONE ]===-----";

        echo "\n\n";

        return Command::SUCCESS;
    }
}