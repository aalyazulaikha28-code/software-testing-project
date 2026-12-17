import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.time.Duration;
import java.util.concurrent.TimeUnit;
import org.junit.jupiter.api.AfterAll;
import org.junit.jupiter.api.AfterEach;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.TestInfo;
import org.openqa.selenium.*;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.chrome.ChromeOptions;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.WebDriverWait;
import static org.junit.jupiter.api.Assertions.*;

public abstract class AuthTestBase {
    protected static final String BASE = System.getProperty("plantcare.url", "http://127.0.0.1:8000");
    protected static final String USER = "admin";
    protected static final String ORIGINAL = "Admin123";
    protected WebDriver driver;
    protected WebDriverWait wait;

    static void resetDemoAccount() throws IOException, InterruptedException {
        Path seed = Path.of("..", "database", "reset-test-user.php").toAbsolutePath().normalize();
        Process proc = new ProcessBuilder("php", seed.toString()).redirectErrorStream(true).start();
        boolean finished = proc.waitFor(15, TimeUnit.SECONDS);
        if (!finished) {
            proc.destroyForcibly();
            fail("Demo account reset timed out.");
        }
        String output = new String(proc.getInputStream().readAllBytes());
        assertEquals(0, proc.exitValue(), "Unable to reset demo account: " + output);
        assertTrue(output.contains("Local demo account reset."), output);
    }

    @BeforeEach
    void setup() throws Exception {
        resetDemoAccount();
        ChromeOptions options = new ChromeOptions();
        options.addArguments("--window-size=1200,850");
        driver = new ChromeDriver(options);
        wait = new WebDriverWait(driver, Duration.ofSeconds(10));
        driver.get(BASE + "/login.php");
    }

    protected void login(String username, String password) {
        driver.findElement(By.id("username")).sendKeys(username);
        driver.findElement(By.id("password")).sendKeys(password);
        driver.findElement(By.id("login-btn")).click();
    }

    protected void assertLoggedIn() {
        wait.until(ExpectedConditions.urlContains("/records.php"));
        wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("nav-password")));
    }

    protected void changePassword(String password, String confirmation) {
        driver.findElement(By.id("nav-password")).click();
        wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("new-password")));
        driver.findElement(By.id("new-password")).sendKeys(password);
        driver.findElement(By.id("confirm-password")).sendKeys(confirmation);
        driver.findElement(By.id("change-password-btn")).click();
    }

    protected void screenshot(String name) throws IOException {
        Path evidence = Path.of("..", "evidence", "authentication").toAbsolutePath().normalize();
        Files.createDirectories(evidence);
        Files.write(evidence.resolve(name + ".png"),
            ((TakesScreenshot) driver).getScreenshotAs(OutputType.BYTES));
    }

    @AfterEach
    void cleanup(TestInfo info) throws Exception {
        if (driver != null) {
            try {
                String display = info.getDisplayName();
                String name = info.getTestMethod().orElseThrow().getName();
                if (display.startsWith("Additional complexity check ")) {
                    name += "_" + display.replaceAll("[^0-9]", "");
                }
                screenshot(name);
            } finally {
                driver.quit();
            }
        }
    }

    @AfterAll
    static void restoreDemoAccount() throws Exception {
        resetDemoAccount();
    }
}
