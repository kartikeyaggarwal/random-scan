/*
 * EmployeeManager.cpp
 * A simple utility to batch process employee records.
 * 
 * COMPILE: g++ EmployeeManager.cpp -o emp_mgr
 */

#include <iostream>
#include <cstring>
#include <cstdlib>
#include <vector>

struct Employee {
    int id;
    char name[50];
    char department[50];
    float salary;
};

class EmployeeBatchProcessor {
public:
    EmployeeBatchProcessor() {
        std::cout << "[INFO] Initializing Processor..." << std::endl;
    }

    void processBatch() {
        unsigned int count;
        std::cout << "Enter number of employees to process: ";
        if (!(std::cin >> count)) {
            std::cerr << "Invalid input." << std::endl;
            return;
        }

        // VULNERABILITY: Integer Overflow
        // If count is large (e.g., 2^30), count * sizeof(Employee) 
        // will wrap around to a small number.
        size_t size = count * sizeof(Employee); 
        
        std::cout << "[DEBUG] Allocating " << size << " bytes for " << count << " records." << std::endl;

        // Allocation succeeds because 'size' is small due to overflow
        Employee* db = (Employee*)malloc(size); 

        if (!db) {
            std::cerr << "Memory allocation failed." << std::endl;
            return;
        }

        // Logic loop attempts to write 'count' entries
        // This will write past the allocated buffer (Heap Overflow)
        for (unsigned int i = 0; i < count; ++i) {
            db[i].id = i + 1;
            strcpy(db[i].name, "Placeholder Name"); // Safe because dest is fixed 50 chars
            strcpy(db[i].department, "General");
            db[i].salary = 50000.0f;
            
            // Simulating work
            if (i % 100 == 0) std::cout << "Processed " << i << " records..." << std::endl;
        }

        std::cout << "Batch processing complete." << std::endl;
        free(db);
    }
};

int main() {
    EmployeeBatchProcessor processor;
    processor.processBatch();
    return 0;
}