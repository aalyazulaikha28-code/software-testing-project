import sys
import time
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select, WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

BASE_URL = "http://localhost/software-testing-project/website"
USERNAME = "admin"
PASSWORD = "Admin123"
HOLD_SECONDS = 5


def row_names(driver):
    rows = driver.find_elements(By.CSS_SELECTOR, "table.data-table tbody tr")
    return [r.find_elements(By.TAG_NAME, "td")[1].text.strip() for r in rows]


def open_records(driver):
    wait = WebDriverWait(driver, 15)
    driver.get(f"{BASE_URL}/login.php")
    username_input = wait.until(EC.presence_of_element_located((By.ID, "username")))
    username_input.clear()
    username_input.send_keys(USERNAME)
    driver.find_element(By.ID, "password").send_keys(PASSWORD)
    driver.find_element(By.ID, "login-btn").click()
    wait.until(EC.presence_of_element_located((By.ID, "records-heading")))
    driver.find_element(By.CSS_SELECTOR, "form.filter-bar a[href='records.php']").click()


def test_3a1(driver):
    driver.find_element(By.CSS_SELECTOR, "form.filter-bar button[type='submit']").click()
    names = row_names(driver)
    assert set(names) == {"Aisyah", "Badrul", "Chong", "Diana"}, f"Unexpected: {names}"
    print("3A-1 PASS (empty search -> all records)")
    time.sleep(HOLD_SECONDS)


def test_3a2(driver):
    Select(driver.find_element(By.CSS_SELECTOR, "select[name='sort']")).select_by_value("name")
    Select(driver.find_element(By.CSS_SELECTOR, "select[name='dir']")).select_by_value("ASC")
    driver.find_element(By.CSS_SELECTOR, "form.filter-bar button[type='submit']").click()
    assert row_names(driver) == ["Aisyah", "Badrul", "Chong", "Diana"]
    print("3A-2 PASS (NAME ASC)")
    time.sleep(HOLD_SECONDS)


def test_3a3(driver):
    Select(driver.find_element(By.CSS_SELECTOR, "select[name='sort']")).select_by_value("name")
    Select(driver.find_element(By.CSS_SELECTOR, "select[name='dir']")).select_by_value("DESC")
    old_table = driver.find_element(By.CSS_SELECTOR, "table.data-table")
    driver.find_element(By.CSS_SELECTOR, "form.filter-bar button[type='submit']").click()
    WebDriverWait(driver, 10).until(EC.staleness_of(old_table))
    assert row_names(driver) == ["Diana", "Chong", "Badrul", "Aisyah"]
    print("3A-3 PASS (NAME DESC)")
    time.sleep(HOLD_SECONDS)


def test_3a4(driver):
    Select(driver.find_element(By.CSS_SELECTOR, "select[name='gender']")).select_by_value("Male")
    old_table = driver.find_element(By.CSS_SELECTOR, "table.data-table")
    driver.find_element(By.CSS_SELECTOR, "form.filter-bar button[type='submit']").click()
    WebDriverWait(driver, 10).until(EC.staleness_of(old_table))
    names = row_names(driver)
    assert names == ["Badrul", "Chong"], f"Actual rows: {names}"
    print("3A-4 PASS (gender=Male)")
    time.sleep(HOLD_SECONDS)


def test_3a5(driver):
    query = "Aisyah"
    search_input = driver.find_element(By.CSS_SELECTOR, "form.filter-bar input[name='q']")
    search_input.clear()
    search_input.send_keys(query)
    old_table = driver.find_element(By.CSS_SELECTOR, "table.data-table")
    driver.find_element(By.CSS_SELECTOR, "form.filter-bar button[type='submit']").click()
    WebDriverWait(driver, 10).until(EC.staleness_of(old_table))
    names = row_names(driver)
    print("Actual rows:", names)
    time.sleep(HOLD_SECONDS)
    assert names == [query], f"Actual rows: {names}"
    print(f"3A-5 PASS (search '{query}')")


TESTS = {
    "3a1": test_3a1,
    "3a2": test_3a2,
    "3a3": test_3a3,
    "3a4": test_3a4,
    "3a5": test_3a5,
}


def main():
    selected = sys.argv[1:] or ["3a1", "3a2", "3a3", "3a4", "3a5"]
    driver = webdriver.Chrome()
    try:
        for key in selected:
            open_records(driver)
            TESTS[key](driver)
    finally:
        driver.quit()


if __name__ == "__main__":
    main()
