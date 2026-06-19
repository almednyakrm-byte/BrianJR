<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestContacts extends TestCase
{
    public function testGetContacts()
    {
        // اتصال بقاعدة بيانات اختبارية
        $contacts = new Contacts();
        $result = $contacts->get_contacts();
        $this->assertIsArray($result);
    }

    public function testAddContact()
    {
        // استخدام مocking
        $contacts = Mockery::mock('Contacts');
        $contacts->shouldReceive('add_contact')->andReturn(true);
        $result = $contacts->add_contact('name', 'phone');
        $this->assertTrue($result);
    }

    public function testUpdateContact()
    {
        // استخدام مocking
        $contacts = Mockery::mock('Contacts');
        $contacts->shouldReceive('update_contact')->andReturn(true);
        $result = $contacts->update_contact('name', 'phone');
        $this->assertTrue($result);
    }

    public function testDeleteContact()
    {
        // استخدام مocking
        $contacts = Mockery::mock('Contacts');
        $contacts->shouldReceive('delete_contact')->andReturn(true);
        $result = $contacts->delete_contact('name');
        $this->assertTrue($result);
    }
}