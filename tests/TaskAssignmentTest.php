<?php

namespace RandomizeDuties\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Basic tests for task assignment logic
 * 
 * These tests verify the core functionality of randomizing
 * task assignments to employees.
 */
class TaskAssignmentTest extends TestCase
{
    /**
     * Test that array_rand returns a valid index
     */
    public function testArrayRandReturnsValidIndex(): void
    {
        $employees = ["John", "Ray", "West", "Garrett"];
        $randomIndex = array_rand($employees);
        
        $this->assertArrayHasKey($randomIndex, $employees);
        $this->assertIsInt($randomIndex);
        $this->assertGreaterThanOrEqual(0, $randomIndex);
        $this->assertLessThan(count($employees), $randomIndex);
    }
    
    /**
     * Test that we can assign tasks to employees
     */
    public function testTaskAssignment(): void
    {
        $employees = ["John", "Ray", "West", "Garrett"];
        $tasks = ["Trash", "Floors", "Vacuum", "WorkBenches", "Display Cases", "Windows"];
        
        $assignments = [];
        foreach ($tasks as $task) {
            $assignments[$task] = $employees[array_rand($employees)];
        }
        
        // Verify all tasks were assigned
        $this->assertCount(count($tasks), $assignments);
        
        // Verify each assignment is a valid employee
        foreach ($assignments as $task => $employee) {
            $this->assertContains($employee, $employees);
            $this->assertContains($task, $tasks);
        }
    }
    
    /**
     * Test that empty employee array is handled
     */
    public function testEmptyEmployeeArrayThrowsWarning(): void
    {
        $employees = [];
        
        // Expect warning when using array_rand on empty array
        $this->expectWarning();
        array_rand($employees);
    }
    
    /**
     * Test that tasks array has expected elements
     */
    public function testTasksArrayStructure(): void
    {
        $tasks = ["Trash", "Floors", "Vacuum", "WorkBenches", "Display Cases", "Windows"];
        
        $this->assertIsArray($tasks);
        $this->assertNotEmpty($tasks);
        $this->assertCount(6, $tasks);
        $this->assertContains("Trash", $tasks);
        $this->assertContains("Windows", $tasks);
    }
}
