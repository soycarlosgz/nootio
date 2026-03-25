<?php

namespace App\Controllers\API\V1;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

use App\Models\UsersModel;

class BaseAPIController extends BaseController
{
    use ResponseTrait;

    protected $session;
    protected int $currentUser;

    protected UsersModel $usersModel;

	public const OK = 200;
	public const CREATED = 201;
	public const BAD_REQUEST = 400;
	public const UNAUTHORIZED = 401;
	public const FORBIDDEN = 403;
	public const NOT_FOUND = 404;
	public const VALIDATION_ERROR = 422;

    public function __construct()
    {

        $this->session = session();
        $this->currentUser = $this->session->get('ID');

        $this->usersModel = new UsersModel();

    }

	protected function respondAPI($data = [], $status = self::OK, $message = 'ok')
	{
		return $this->respond([
			'status' => $status,
			'message' => $message,
			'data' => $data
		], $status);
	}

}
