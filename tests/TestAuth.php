<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestAuth extends TestCase
{
    public function testLogin()
    {
        // اتصال بقاعدة بيانات اختبارية
        $auth = new Auth();
        $result = $auth->login('username', 'password');
        $this->assertTrue($result);
    }

    public function testRegister()
    {
        // استخدام مocking
        $auth = Mockery::mock('Auth');
        $auth->shouldReceive('register')->andReturn(true);
        $result = $auth->register('username', 'password');
        $this->assertTrue($result);
    }

    public function testLogout()
    {
        // استخدام مocking
        $auth = Mockery::mock('Auth');
        $auth->shouldReceive('logout')->andReturn(true);
        $result = $auth->logout();
        $this->assertTrue($result);
    }

    public function testGetData()
    {
        // اتصال بقاعدة بيانات اختبارية
        $auth = new Auth();
        $result = $auth->get_data();
        $this->assertIsArray($result);
    }

    public function testAddUser()
    {
        // استخدام مocking
        $auth = Mockery::mock('Auth');
        $auth->shouldReceive('add_user')->andReturn(true);
        $result = $auth->add_user('username', 'password');
        $this->assertTrue($result);
    }

    public function testUpdateUser()
    {
        // استخدام مocking
        $auth = Mockery::mock('Auth');
        $auth->shouldReceive('update_user')->andReturn(true);
        $result = $auth->update_user('username', 'password');
        $this->assertTrue($result);
    }

    public function testDeleteUser()
    {
        // استخدام مocking
        $auth = Mockery::mock('Auth');
        $auth->shouldReceive('delete_user')->andReturn(true);
        $result = $auth->delete_user('username');
        $this->assertTrue($result);
    }
}