<?php

/**
 * @file examples/managerNewColumn/ManagerNewColumnExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: add a column to a manager table.
 *
 * The column is added in JavaScript, see index.js. The PHP part is the API endpoint
 * that the column gets its data from. An example of the response for two files:
 *
 *     {"37": "75%", "38": "75%"}
 */

namespace APP\plugins\generic\backendUiExample\examples\managerNewColumn;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request as IlluminateRequest;
use Illuminate\Http\Response;
use PKP\core\PKPBaseController;
use PKP\handler\APIHandler;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;
use PKP\security\Role;

class ManagerNewColumnExample
{
    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        Hook::add('APIHandler::endpoints::submissions', $this->addRoute(...));
    }

    /**
     * Add the route GET submissions/ithenticate to the submissions API.
     *
     * A route can be added like this without an API controller of its own.
     * That is quick, for more than a route or two a controller is easier to follow.
     */
    public function addRoute(string $hookName, PKPBaseController $apiController, APIHandler $apiHandler): bool
    {
        $apiHandler->addRoute(
            'GET',
            'ithenticate',
            function (IlluminateRequest $request): JsonResponse {
                $fileStatuses = [];
                foreach ((array) $request->query('fileIds') as $fileId) {
                    $fileId = trim($fileId);
                    if (!empty($fileId)) {
                        // Here you would ask your database or a service for the status of the file.
                        // The example returns the same value for every file.
                        $fileStatuses[$fileId] = '75%';
                    }
                }

                return response()->json($fileStatuses, Response::HTTP_OK);
            },
            'backendUiExample.ithenticate',
            [
                Role::ROLE_ID_SITE_ADMIN,
                Role::ROLE_ID_MANAGER,
                Role::ROLE_ID_SUB_EDITOR,
            ]
        );

        return Hook::CONTINUE;
    }
}
