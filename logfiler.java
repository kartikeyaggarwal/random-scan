/*
 * LogViewer.java
 * A utility to read log files from the server.
 */

import java.io.BufferedReader;
import java.io.File;
import java.io.FileReader;
import java.io.IOException;
import java.util.Scanner;

public class LogViewer {

    private static final String LOG_DIR = "/var/www/html/logs/";

    public static void main(String[] args) {
        Scanner scanner = new Scanner(System.in);
        System.out.println("--- System Log Viewer ---");
        System.out.print("Enter log filename (e.g., app.log): ");
        
        String filename = scanner.nextLine();
        
        if (isValidFilename(filename)) {
            viewLog(filename);
        } else {
            System.out.println("Access Denied: Invalid characters in filename.");
        }
    }

    // VULNERABILITY: Weak Validation
    // This only checks if the file starts with a slash or contains null bytes.
    // It does NOT check for ".." traversal sequences.
    private static boolean isValidFilename(String filename) {
        if (filename == null || filename.trim().isEmpty()) {
            return false;
        }
        // Attempt to block absolute paths
        if (filename.startsWith("/")) {
            return false;
        }
        // Attempt to block null byte injection
        if (filename.contains("\0")) {
            return false;
        }
        return true;
    }

    private static void viewLog(String filename) {
        // Construct the full path
        // Vulnerability: Input "text/../../../../etc/passwd" will resolve outside LOG_DIR
        File file = new File(LOG_DIR + filename);
        
        System.out.println("[DEBUG] Opening file: " + file.getAbsolutePath());

        if (!file.exists()) {
            System.out.println("Error: File not found.");
            return;
        }

        try (BufferedReader br = new BufferedReader(new FileReader(file))) {
            String line;
            System.out.println("\n--- FILE CONTENT ---");
            while ((line = br.readLine()) != null) {
                System.out.println(line);
            }
            System.out.println("--- END OF FILE ---\n");
        } catch (IOException e) {
            System.out.println("Error reading file: " + e.getMessage());
        }
    }
}