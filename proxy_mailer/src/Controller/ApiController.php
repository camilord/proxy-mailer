<?php

namespace App\Controller;

use App\Mailbox\Mailbox;
use App\Service\AccountAuthorization;
use camilord\utilus\Security\Sanitizer;
use camilord\utilus\String\DateTimeUtil;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_routes')]
class ApiController extends BaseController
{
    #[Route('/', name: 'api_route_index')]
    public function indexAction(): JsonResponse
    {
        return $this->json([
            'timestamp' => DateTimeUtil::now(),
        ]);
    }

    #[Route('/receive', name: 'api_route_index', methods: ['POST'])]
    public function receiveAction(): JsonResponse
    {
        // authentication parameters
        $username = Sanitizer::email_cleaner($this->getRequest()->request->get('username'));
        $password = Sanitizer::xss_clean($this->getRequest()->request->get('password'));
        $host = Sanitizer::xss_clean($this->getRequest()->request->get('host'));

        $auth = new AccountAuthorization(
            $this->getEntityManager(), 
            $username, $password, $host
        );

        if (!$auth->is_authorized()) 
        {
            return $this->json([
                'success' => false,
                'message' => 'Error! Invalid account credentials.',
                'timestamp' => DateTimeUtil::now(),
            ], Response::HTTP_UNAUTHORIZED);
        }

        // mail parameters
        $recipient = Sanitizer::email_cleaner($this->getRequest()->request->get('recipient'));
        // $recipients = explode(',', $this->getRequest()->request->get('recipients', ''));
        $cc = Sanitizer::email_cleaner($this->getRequest()->request->get('cc'));
        $bcc = Sanitizer::email_cleaner($this->getRequest()->request->get('bcc'));
        $subject = Sanitizer::xss_clean($this->getRequest()->request->get('subject'));
        $message = $this->getRequest()->request->get('message');
        // $attachments = $this->getRequest()->request->get('attachments') ?? [];

        $hash_id = md5(json_encode([
            $recipient, $cc, $bcc, $subject, $message
        ]));

        if (!$recipient || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'success' => false,
                'message' => 'Error! Invalid recipient email address.',
                'timestamp' => DateTimeUtil::now(),
            ]);
        } else if ($cc && !filter_var($cc, FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'success' => false,
                'message' => 'Error! Invalid CC recipient email address.',
                'timestamp' => DateTimeUtil::now(),
            ]);
        } else if ($bcc && !filter_var($bcc, FILTER_VALIDATE_EMAIL)) {
            return $this->json([
                'success' => false,
                'message' => 'Error! Invalid CC recipient email address.',
                'timestamp' => DateTimeUtil::now(),
            ]);
        } else if (strlen(trim($subject)) < 2) {
            return $this->json([
                'success' => false,
                'message' => 'Error! Please enter the subject.',
                'timestamp' => DateTimeUtil::now(),
            ]);
        } else if (strlen(trim($message)) < 2) {
            return $this->json([
                'success' => false,
                'message' => 'Error! Please enter a message.',
                'timestamp' => DateTimeUtil::now(),
            ]);
        }

        $mailbox = new Mailbox($this->getEntityManager());
        $id = $mailbox->add($recipient, $subject, $message, $cc, $bcc);

        if ($id > 0) 
        {
            return $this->json([
                'success' => true,
                'message' => 'Success',
                'message_id' => $id,
                'message_hash' => $hash_id,
                'timestamp' => DateTimeUtil::now(),
            ]);
        }
        
        return $this->json([
            'success' => false,
            'message' => 'Error! Unable to process your request.',
            'timestamp' => DateTimeUtil::now(),
        ]);
    }

}