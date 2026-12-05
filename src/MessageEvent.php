<?php
/*
 * PSX is an open source PHP framework to develop RESTful APIs.
 * For the current version and information visit <https://phpsx.org>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace PSX\Http;

/**
 * Represents a Server-Sent-Event message
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 * @see     https://html.spec.whatwg.org/multipage/server-sent-events.html
 */
class MessageEvent
{
    public function __construct(
        public string $data,
        public ?string $event,
        public ?string $id = null,
        public ?int $retry = null,
    ) {
    }

    public function toString(): string
    {
        $message = '';

        if ($this->event !== null) {
            $message .= 'event: ' . $this->event . "\n";
        }

        $message .= 'data: ' . $this->data . "\n";

        if ($this->id !== null) {
            $message .= 'id: ' . $this->id . "\n";
        }

        if ($this->retry !== null) {
            $message .= 'retry: ' . $this->retry . "\n";
        }

        $message .= "\n";

        return $message;
    }
}
