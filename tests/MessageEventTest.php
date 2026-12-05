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

namespace PSX\Http\Tests;

use PHPUnit\Framework\TestCase;
use PSX\Http\Message;
use PSX\Http\MessageEvent;
use PSX\Http\Stream\StringStream;

/**
 * MessageEventTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class MessageEventTest extends TestCase
{
    public function testConstructor()
    {
        $message = new MessageEvent('foo', 'bar', null, null);

        $expect = 'event: bar' . "\n" . 'data: foo' . "\n\n";

        $this->assertEquals($expect, $message->toString());
    }

    public function testConstructorFull()
    {
        $message = new MessageEvent('foo', 'bar', '123', 1);

        $expect = 'event: bar' . "\n" . 'data: foo' . "\n" . 'id: 123' . "\n" . 'retry: 1' . "\n\n";

        $this->assertEquals($expect, $message->toString());
    }
}
