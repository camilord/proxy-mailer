<?php


namespace App\Controller;

use App\Common\Constants;
use App\Common\SystemConfig;
use App\Entity\User;
use camilord\utilus\Data\ArrayUtilus;
use camilord\utilus\Encryption\DataCrypt7x;
use camilord\utilus\Security\Sanitizer;
use camilord\utilus\String\DateTimeUtil;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\Session;

/**
 * Class BaseController
 * @package App\Controller
 */
abstract class BaseController extends AbstractController
{
    /**
     * 
     
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $em;

    /**
     * @var Connection
     */
    private Connection $connection;

    /**
     * @var Session
     */
    private Session $session;

    /**
     * @var DataCrypt7x
     */
    private DataCrypt7x $crypt;

    /**
     * Summary of request
     * @var Request
     */
    private $request;

    /**
     * Summary of config
     * @var SystemConfig
     */
    private SystemConfig $config;

    /**
     * BaseController constructor.
     * @param EntityManagerInterface $em
     * @param RequestStack $requestStack
     */
    public function __construct(EntityManagerInterface $em, RequestStack $requestStack)
    {
        $this->em = $em;
        $this->request = $requestStack->getMainRequest();
        $session = $requestStack->getSession();
        $this->connection = $em->getConnection();
        if (!$session->isStarted()) {
            $session->start();
        }
        $this->session = $session;
        // initialise requirements
        $this->init();
    }

    public function getConfig(): SystemConfig
    {
        if (!isset($this->config)) {
            $this->config = new SystemConfig($this->getDb());
        }

        return $this->config;
    }

    /**
     * initialise
     */
    private function init() 
    {
        // data encryption
        $this->crypt = new DataCrypt7x();
        $this->crypt->iv_key = $_ENV['CRYPT_KEY'] ?? '';
        $this->crypt->secret_key = $_ENV['CRYPT_SECRET'] ?? '';
    }

    /**
     * @return Connection
     */
    public function getQueryDriver()
    {
        return $this->getConnection();
    }

    /**
     * @return Connection
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * @return Connection
     */
    public function getDb()
    {
        return $this->getConnection();
    }

    /**
     * @return Session
     */
    public function getSession() {
        return $this->session;
    }

    /**
     * @return DataCrypt7x
     */
    public function getDataCrypt(): DataCrypt7x
    {
        return $this->crypt;
    }

    /**
     * Summary of getRequest
     * @return Request
     */
    public function getRequest(): Request {
        return $this->request;
    }

    // ============================================

    public function defaultJsonResponse(
        bool $result,
        string $message, 
        array $data = [],
        int $response_code = Response::HTTP_OK, 
    ) : JsonResponse
    {
        $response = [
            'result' => $result,
            'message' => $message,
            'timestamp' => DateTimeUtil::now(),
        ];

        if (ArrayUtilus::haveData($data)) {
            $response = array_merge($response, $data);
        }
        
        return new JsonResponse($response, $response_code);
    }

    public function getDefaultViewParams(): array {

        /**
         * @var User $user
         */
        $user = $this->getUser();

        $view_params = [
            'user_id' => 0,
            'user_name' => null,
        ];

        if ($user) {
            $view_params['user_id'] = $user->getId();
        }

        return $view_params;
    }

    /**
     * Get the value of em
     * @return EntityManagerInterface
     */
    public function getEntityManager(): EntityManagerInterface
    {
        return $this->em;
    }

}