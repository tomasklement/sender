<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\QueryString;
use App\Exception\InvalidCallException;

class QueryStringTest extends TestCase
{
    public function testGettingQueryStringParameters(): void
    {
        $queryParameters = [
            'n' => 'notification_name',
            'p' => 'some_password',
            'a' => 'some_value',
            'b' => 'another_value'
        ];
        $queryString = new QueryString($queryParameters);

        $this->assertEquals($queryParameters['n'], $queryString->getNotificationName());
        $this->assertEquals($queryParameters['p'], $queryString->getPassword());

        $this->assertEquals($queryParameters['a'], $queryString->getParamByName('a'));
        $this->assertEquals($queryParameters['b'], $queryString->getParamByName('b'));

        $additionalParams = $queryString->getAdditionalParams();
        $this->assertCount(2, $additionalParams);
        $this->assertEquals($queryParameters['a'], $additionalParams['a']);
        $this->assertEquals($queryParameters['b'], $additionalParams['b']);
    }

    public function testGetParamByNameFail(): void
    {
        $queryString = new QueryString([]);

        $this->expectException(InvalidCallException::class);
        $this->expectExceptionMessage('Missing required URL parameter: "b"');

        $queryString->getParamByName('b');
    }

    public function testGetNotificationNameFail(): void
    {
        $queryString = new QueryString([]);

        $this->expectException(InvalidCallException::class);
        $this->expectExceptionMessage('Missing required URL parameter: "n"');

        $queryString->getNotificationName();
    }

    public function testGetPasswordFail(): void
    {
        $queryString = new QueryString([]);

        $this->expectException(InvalidCallException::class);
        $this->expectExceptionMessage('Missing required URL parameter: "p"');

        $queryString->getPassword();
    }
}
