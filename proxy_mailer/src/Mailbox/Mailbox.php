<?php
/**
 * TA Portal
 * Copyright 2022
 * Generated in PhpStorm.
 * Developer: Camilo Lozano III - www.camilord.com
 *                              - github.com/camilord
 *                              - linkedin.com/in/camilord
 *
 * taportal - Mailbox.php
 * Username: Camilo
 * Date: 10/02/2021
 * Time: 8:31 PM
 */

namespace App\Mailbox;


use camilord\utilus\Data\ArrayUtilus;

/**
 * Class Mailbox
 * @package App\Mailbox
 */
class Mailbox extends BaseMail
{
    const MAX_ATTEMPTS = 5;

    /**
     * @param string $recipient
     * @param string $subject
     * @param string $message
     * @param string|null $cc
     * @param string|null $bcc
     * @return int
     * @throws \Doctrine\DBAL\Exception
     */
    public function queue(
        string $recipient, string $subject, string $message,
        string $cc = null, string $bcc = null
    ) {
        return $this->add($recipient, $subject, $message, $cc, $bcc);
    }

    /**
     * @param string $recipient
     * @param string $subject
     * @param string $message
     * @param string|null $cc
     * @param string|null $bcc
     * @return int
     * @throws \Doctrine\DBAL\Exception
     */
    public function add(
        string $recipient, string $subject, string $message,
        ?string $cc = null, ?string $bcc = null
    ) {
        $data = [
            'recipient' => $recipient,
            'cc' => $cc,
            'bcc' => $bcc,
            'subject' => $subject,
            'message' => $message,
        ];

        $data['hash_id'] = md5(json_encode($data));
        $data['created'] = date('Y-m-d H:i:s');

        $exists_id = $this->exists($data['hash_id']);
        if ($exists_id > 0) {
            return $exists_id;
        } else {
            $this->getDb()->insert('mailbox', $data);
            return (int)$this->getDb()->lastInsertId();
        }
    }

    /**
     * @param string $hash_id
     * @return int
     * @throws \Doctrine\DBAL\Exception
     */
    private function exists(string $hash_id) {
        $q = "SELECT id FROM mailbox WHERE hash_id = ?";
        $data = $this->getDb()->fetchAssociative($q, [$hash_id]);
        return (ArrayUtilus::haveData($data)) ? (int)$data['id'] : 0;
    }

    /**
     * @param int $mail_id
     * @return int
     * @throws \Doctrine\DBAL\Exception
     */
    public function mark_sent(int $mail_id): int {
        return $this->getDb()->update('mailbox', [
            'sent' => date('Y-m-d H:i:s')
        ], [
            'id' => $mail_id
        ]);
    }

    /**
     * @param int $mail_id
     * @param int $attempts
     * @return int
     * @throws \Doctrine\DBAL\Exception
     */
    public function set_attempts(
        int $mail_id, int $attempts, 
        ?string $error_message = null
    ): int {
        return $this->getDb()->update('mailbox', [
            'attempts' => $attempts,
            'last_error' => $error_message,
        ], [
            'id' => $mail_id
        ]);
    }

    /**
     * @param int $limit
     * @return mixed[]
     */
    public function get_unsent_mails(int $limit = 5) {
        $q = "SELECT * FROM mailbox WHERE `sent` IS NULL 
                AND deleted IS NULL AND attempts < ? 
              LIMIT {$limit}";
        return $this->getDb()->fetchAllAssociative($q, [ self::MAX_ATTEMPTS ]);
    }
}