<?php

namespace Tests\Model;

use PHPUnit\Framework\TestCase;
use App\Model\QueryString;
use App\Model\Runtime;

class QueryStringTest extends TestCase
{
    public function testContactCreation(): void
    {
        $queryParameters = [
            'n' => 'notification_name',
            'p' => 'some_password',
            'a' => 'some_value',
            'b' => 'another_value'
        ];
        $queryString = new QueryString($queryParameters, new Runtime());

        $this->assertEquals($queryParameters['n'], $queryString->getNotificationName());
        $this->assertEquals($queryParameters['p'], $queryString->getPassword());

        $this->assertEquals($queryParameters['a'], $queryString->getParamByName('a'));
        $this->assertEquals($queryParameters['b'], $queryString->getParamByName('b'));

        $additionalParams = $queryString->getAdditionalParams();
        $this->assertCount(2, $additionalParams);
        $this->assertEquals($queryParameters['a'], $additionalParams['a']);
        $this->assertEquals($queryParameters['b'], $additionalParams['b']);
    }
}
