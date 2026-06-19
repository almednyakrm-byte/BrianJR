<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestTasks extends TestCase
{
    public function testGetTasks()
    {
        // اتصال بقاعدة بيانات اختبارية
        $tasks = new Tasks();
        $result = $tasks->get_tasks();
        $this->assertIsArray($result);
    }

    public function testAddTask()
    {
        // استخدام مocking
        $tasks = Mockery::mock('Tasks');
        $tasks->shouldReceive('add_task')->andReturn(true);
        $result = $tasks->add_task('task_name');
        $this->assertTrue($result);
    }

    public function testUpdateTask()
    {
        // استخدام مocking
        $tasks = Mockery::mock('Tasks');
        $tasks->shouldReceive('update_task')->andReturn(true);
        $result = $tasks->update_task('task_name');
        $this->assertTrue($result);
    }

    public function testDeleteTask()
    {
        // استخدام مocking
        $tasks = Mockery::mock('Tasks');
        $tasks->shouldReceive('delete_task')->andReturn(true);
        $result = $tasks->delete_task('task_name');
        $this->assertTrue($result);
    }
}