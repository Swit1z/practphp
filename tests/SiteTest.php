<?php

use Model\User;
use PHPUnit\Framework\TestCase;

class SiteTest extends TestCase
{
    /**
     * @dataProvider additionProvider
     * @runInSeparateProcess
     */
    public function testSignup(string $httpMethod, array $userData, string $message): void
    {
        //Выбираем занятый логин из базы данных
        if ($userData['login'] === 'login is busy') {
            $userData['login'] = User::get()->first()->login;
        }

        //Создаем заглушку для класса Request
        $request = $this->createMock(\Src\Request::class);
        //Переопределяем метод all() и свойство method
        $request->expects($this->any())
            ->method('all')
            ->willReturn($userData);
        $request->method = $httpMethod;

        //Сохраняем результат работы метода в переменную
        $result = (new \Controller\Site())->signup($request);

        if (!empty($result)) {
            //Проверяем варианты с ошибками валидации
            $message = '/' . preg_quote($message, '/') . '/';
            $this->expectOutputRegex($message);
            return;
        }

        //Проверяем добавился ли пользователь в базу данных
        $this->assertTrue((bool)User::where('login', $userData['login'])->count());
        //Удаляем созданного пользователя из базы данных
        User::where('login', $userData['login'])->delete();
    }

    //Метод, возвращающий набор тестовых данных
    public function additionProvider(): array
    {
        return [
            ['GET', ['surname' => '', 'name' => '', 'login' => '', 'password' => ''],
                '<pre></pre>'
            ],
            ['POST', ['surname' => '', 'name' => '', 'login' => '', 'password' => ''],
                '<pre>{"surname":["Поле surname пусто"],"name":["Поле name пусто"],"login":["Поле login пусто","Поле login должно содержать только латинские буквы и цифры"],"password":["Поле password пусто"]}</pre>',
            ],
            ['POST', ['surname' => 'admin', 'name' => 'admin', 'login' => 'login is busy', 'password' => 'admin'],
                '<pre>{"login":["Поле login должно быть уникально"]}</pre>',
            ],
            ['POST', ['surname' => 'admin', 'name' => 'admin', 'login' => md5(time()), 'password' => 'admin'],
                ''
            ],
        ];
    }

    /**
     * @dataProvider loginProvider
     * @runInSeparateProcess
     */
    public function testLogin(string $httpMethod, array $userData, string $message): void
    {
        //Создаем заглушку для класса Request
        $request = $this->createMock(\Src\Request::class);
        //Переопределяем метод all() и свойство method
        $request->expects($this->any())
            ->method('all')
            ->willReturn($userData);
        $request->method = $httpMethod;

        //Сохраняем результат работы метода в переменную
        $result = (new \Controller\Site())->login($request);

        if (!empty($result)) {
            //Проверяем варианты с ошибками входа
            $message = '/' . preg_quote($message, '/') . '/';
            $this->expectOutputRegex($message);
            return;
        }

        //Проверяем, что пользователь аутентифицирован
        $this->assertTrue(\Src\Auth\Auth::check());
    }

    //Метод, возвращающий набор тестовых данных для входа
    public function loginProvider(): array
    {
        return [
            ['GET', ['login' => '', 'password' => ''],
                '<h3></h3>'
            ],
            ['POST', ['login' => '', 'password' => ''],
                'Заполните все поля',
            ],
            ['POST', ['login' => 'admin', 'password' => 'wrong'],
                'Неправильные логин или пароль',
            ],
            ['POST', ['login' => 'admin', 'password' => 'admin'],
                ''
            ],
        ];
    }

    //Настройка конфигурации окружения
    protected function setUp(): void
    {
        //Установка переменной среды
        $_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);

        //Создаем экземпляр приложения
        $GLOBALS['app'] = new Src\Application(new Src\Settings([
            'app' => include $_SERVER['DOCUMENT_ROOT'] . '/config/app.php',
            'db' => include $_SERVER['DOCUMENT_ROOT'] . '/config/db.php',
            'path' => include $_SERVER['DOCUMENT_ROOT'] . '/config/path.php',
        ]));

        //Глобальная функция для доступа к объекту приложения
        if (!function_exists('app')) {
            function app()
            {
                return $GLOBALS['app'];
            }
        }
    }
}
