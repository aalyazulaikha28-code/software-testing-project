import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.ValueSource;
import org.openqa.selenium.By;
import org.openqa.selenium.support.ui.ExpectedConditions;
import static org.junit.jupiter.api.Assertions.*;

public class ChangePasswordTest extends AuthTestBase {
    private void assertWarning(String expected) {
        assertEquals(expected,
            wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("change-error"))).getText());
    }

    @Test void TC_5A_successfulPasswordChange() throws Exception {
        login(USER, ORIGINAL);
        assertLoggedIn();
        changePassword("Garden123!", "Garden123!");
        assertEquals("Password changed successfully.",
            wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("change-success"))).getText());
        screenshot("TC_5A_passwordChangeMessage");
        driver.findElement(By.id("logout-btn")).click();
        wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("username")));
        login(USER, ORIGINAL);
        assertEquals("Invalid username or password.",
            wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("login-error"))).getText());
        driver.findElement(By.id("username")).clear();
        login(USER, "Garden123!");
        assertLoggedIn();
    }

    @Test void TC_5B1_newPasswordTooShort() {
        login(USER, ORIGINAL);
        assertLoggedIn();
        changePassword("short", "Garden123!");
        assertWarning("New password must be at least 8 characters.");
    }

    @Test void TC_5B2_confirmPasswordTooShort() {
        login(USER, ORIGINAL);
        assertLoggedIn();
        changePassword("Garden123!", "short");
        assertWarning("Confirm password must be at least 8 characters.");
    }

    @Test void TC_5B3_passwordMismatch() {
        login(USER, ORIGINAL);
        assertLoggedIn();
        changePassword("Garden123!", "Different123!");
        assertWarning("Passwords do not match.");
    }

    @ParameterizedTest(name = "Additional complexity check {index}")
    @ValueSource(strings = {"garden123!", "GARDEN123!", "Gardenabc!", "Garden123"})
    void extra_passwordMissingRequiredCharacterType(String candidate) {
        login(USER, ORIGINAL);
        assertLoggedIn();
        changePassword(candidate, candidate);
        assertWarning("New password must include an uppercase letter, a lowercase letter, a number and a special symbol.");
    }

    @Test void extra_passwordVisibilityToggle() {
        login(USER, ORIGINAL);
        assertLoggedIn();
        driver.findElement(By.id("nav-password")).click();
        wait.until(ExpectedConditions.visibilityOfElementLocated(By.id("new-password")));
        for (String field : new String[] {"new-password", "confirm-password"}) {
            var input = driver.findElement(By.id(field));
            var toggle = driver.findElement(By.id("toggle-" + field));
            input.sendKeys("Garden123!");
            assertEquals("password", input.getDomAttribute("type"));
            toggle.click();
            assertEquals("text", input.getDomAttribute("type"));
            assertEquals("Garden123!", input.getDomProperty("value"));
            assertEquals("true", toggle.getDomAttribute("aria-pressed"));
            toggle.click();
            assertEquals("password", input.getDomAttribute("type"));
            assertEquals("false", toggle.getDomAttribute("aria-pressed"));
        }
    }
}
