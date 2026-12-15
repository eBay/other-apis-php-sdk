<?php

// Copyright 2026 eBay Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.

declare(strict_types=1);

namespace EBay\OtherApis\Clients\GraphQL;

use EBay\OtherApis\Configuration\RequestOptions;
use EBay\OtherApis\GraphQL\Operations\OtherApisOperations;
use EBay\OtherApis\GraphQL\Types\User\Output\UserOutput;

final class OtherApisGraphQLClient
{
    public function __construct(private readonly DynamicGraphQLClient $dynamic) {}

    public function user(?string $accessToken = null, ?RequestOptions $requestOptions = null): UserOutput
    {
        $data = $this->dynamic->execute(
            OtherApisOperations::USER(),
            [],
            $accessToken,
            $requestOptions
        );
        return UserOutput::fromArray($data['user'] ?? []);
    }

    /**
     * Execute an arbitrary GraphQL query string and return the raw `data` payload.
     *
     * **WARNING — injection risk.** Never interpolate user-supplied input directly into
     * `$query`. Always pass dynamic values via `$variables` so the server handles
     * escaping.
     *
     * @param array<string, mixed> $variables
     * @return array<string, mixed>
     */
    public function executeRawUnsafe(string $query, array $variables = [], ?string $accessToken = null, ?RequestOptions $requestOptions = null): array
    {
        return $this->dynamic->execute($query, $variables, $accessToken, $requestOptions);
    }
}
