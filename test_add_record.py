import time
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select, WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

BASE_URL = "http://localhost/software-testing-project/website"
HOLD_SECONDS = 2


def submit_add_record_form(driver):
    save_btn = driver.find_element(By.ID, "save-record-btn")
    driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", save_btn)
    time.sleep(0.5)
    driver.execute_script("document.getElementById('add-record-form').submit();")
    time.sleep(1.5)


def test_1a1(driver):
    driver.get(f"{BASE_URL}/login.php")
    driver.maximize_window()
    input("Sila login secara manual di Chrome, bila dah masuk dashboard tekan ENTER di terminal...")
    print("1A-1 PASS (valid login -> redirected to dashboard)")
    time.sleep(HOLD_SECONDS)


def test_2a1(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("Aina")
    driver.find_element(By.ID, "record-phone").send_keys("012-3456789")
    driver.find_element(By.ID, "record-email").send_keys("aina@example.com")
    driver.find_element(By.ID, "record-state").send_keys("Terengganu")
    Select(driver.find_element(By.ID, "record-gender")).select_by_visible_text("Female")
    driver.find_element(By.ID, "plant-type").send_keys("Monstera")
    driver.execute_script("document.getElementById('watering-date').value = '2026-12-22';")
    driver.find_element(By.ID, "record-location").send_keys("Front porch")

    submit_add_record_form(driver)
    success = driver.find_elements(By.ID, "add-record-success")
    assert success and "Record added successfully." in success[0].text, "Expected success message"
    print("2A-1 PASS (all valid required & optional fields -> record saved)")
    time.sleep(HOLD_SECONDS)


def test_2a2(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("Ali")
    driver.find_element(By.ID, "record-phone").send_keys("011-2345678")
    driver.find_element(By.ID, "record-email").send_keys("ali@example.com")
    driver.find_element(By.ID, "record-state").send_keys("Kedah")
    Select(driver.find_element(By.ID, "record-gender")).select_by_visible_text("Male")
    driver.find_element(By.ID, "plant-type").send_keys("Cactus")
    driver.execute_script("document.getElementById('watering-date').value = '2026-12-23';")
    driver.find_element(By.ID, "record-location").send_keys("Balcony")

    submit_add_record_form(driver)
    success = driver.find_elements(By.ID, "add-record-success")
    assert success and "Record added successfully." in success[0].text, "Expected success message"
    print("2A-2 PASS (all valid required & optional fields -> record saved)")
    time.sleep(HOLD_SECONDS)


def test_2b1(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("A")
    driver.find_element(By.ID, "record-phone").send_keys("012-3456789")
    driver.find_element(By.ID, "record-email").send_keys("aina@example.com")
    driver.find_element(By.ID, "record-state").send_keys("Terengganu")
    Select(driver.find_element(By.ID, "record-gender")).select_by_visible_text("Female")

    submit_add_record_form(driver)
    errors = driver.find_elements(By.ID, "add-record-error")
    assert errors and "Name must be between 2 and 20 characters." in errors[0].text, "Expected name error"
    print("2B-1 PASS (name < 2 chars -> validation error)")
    time.sleep(HOLD_SECONDS)


def test_2b2(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("Aina")
    driver.find_element(By.ID, "record-phone").send_keys("12345")
    driver.find_element(By.ID, "record-email").send_keys("aina@example.com")
    driver.find_element(By.ID, "record-state").send_keys("Terengganu")
    Select(driver.find_element(By.ID, "record-gender")).select_by_visible_text("Female")

    submit_add_record_form(driver)
    errors = driver.find_elements(By.ID, "add-record-error")
    assert errors and "Phone number must be valid" in errors[0].text, "Expected phone error"
    print("2B-2 PASS (phone < 7 chars -> validation error)")
    time.sleep(HOLD_SECONDS)


def test_2b3(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("Aina")
    driver.find_element(By.ID, "record-phone").send_keys("012-3456789")
    driver.find_element(By.ID, "record-email").send_keys("aina@invalid")
    driver.find_element(By.ID, "record-state").send_keys("Terengganu")
    Select(driver.find_element(By.ID, "record-gender")).select_by_visible_text("Female")

    submit_add_record_form(driver)
    errors = driver.find_elements(By.ID, "add-record-error")
    assert errors and "valid email address" in errors[0].text, "Expected email error"
    print("2B-3 PASS (invalid email format -> validation error)")
    time.sleep(HOLD_SECONDS)


def test_2b4(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("Aina")
    driver.find_element(By.ID, "record-phone").send_keys("012-3456789")
    driver.find_element(By.ID, "record-email").send_keys("aina@example.com")

    submit_add_record_form(driver)
    errors = driver.find_elements(By.ID, "add-record-error")
    assert errors and "State is required" in errors[0].text and "valid gender" in errors[0].text
    print("2B-4 PASS (empty state & gender -> validation error)")
    time.sleep(HOLD_SECONDS)


def test_2b5(driver, wait):
    driver.get(f"{BASE_URL}/add-record.php")
    wait.until(EC.presence_of_element_located((By.ID, "record-name"))).send_keys("Aina")
    driver.find_element(By.ID, "record-phone").send_keys("012-3456789")
    driver.find_element(By.ID, "record-email").send_keys("aina@example.com")
    driver.find_element(By.ID, "record-state").send_keys("Terengganu")
    Select(driver.find_element(By.ID, "record-gender")).select_by_visible_text("Female")
    driver.execute_script("document.getElementById('record-location').value = 'X'.repeat(101);")

    submit_add_record_form(driver)
    errors = driver.find_elements(By.ID, "add-record-error")
    assert errors and "Location must not exceed 100 characters." in errors[0].text, "Expected location error"
    print("2B-5 PASS (location > 100 chars -> validation error)")
    time.sleep(HOLD_SECONDS)


if __name__ == "__main__":
    driver = webdriver.Chrome()
    wait = WebDriverWait(driver, 10)
    try:
        test_1a1(driver)
        test_2a1(driver, wait)
        test_2a2(driver, wait)
        test_2b1(driver, wait)
        test_2b2(driver, wait)
        test_2b3(driver, wait)
        test_2b4(driver, wait)
        test_2b5(driver, wait)
        print("ALL TESTS PASSED (8/8)")
    except Exception as e:
        print("TEST FAIL:", type(e).__name__, "-", e)
        time.sleep(5)
    finally:
        driver.quit()