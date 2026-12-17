import org.junit.jupiter.api.Test;
import org.openqa.selenium.By;
import org.openqa.selenium.support.ui.ExpectedConditions;
import static org.junit.jupiter.api.Assertions.*;

public class LoginTest extends AuthTestBase {
    private void assertRejected() {
        assertEquals("Invalid username or password.",
            wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("login-error"))).getText());
        assertTrue(driver.getCurrentUrl().contains("/login.php"));
    }

    @Test void TC_1A_validCredentials() {
        login(USER, ORIGINAL);
        assertLoggedIn();
    }

    @Test void TC_1B1_invalidUsername() {
        login("Admin", ORIGINAL);
        assertRejected();
    }

    @Test void TC_1B2_invalidPassword() {
        login(USER, "Wrong123");
        assertRejected();
    }

    @Test void TC_1B3_invalidUsernameAndPassword() {
        login("unknown-user", "Wrong123");
        assertRejected();
    }
}
