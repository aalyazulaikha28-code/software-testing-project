# Authentication improvements
Apply to the original PlantCare Authentication bundle. Extract to the repository root while replacing the named authentication files only. Do not replace other members' files.
- Username matching is exact and case sensitive. Login Admin with Admin123 is rejected; admin works.
- New and confirmation passwords have independent accessible Show/Hide buttons.
- New passwords require 8 characters, an uppercase letter, a lowercase letter, a digit, and a special symbol. Valid example: Garden123!
- Original demo password Admin123 stays unchanged until an explicit password change; the CLI test fixture resets only the disposable local admin account.
- The original 8 assessment scenarios remain; updated tests cover case sensitivity and stronger valid inputs. Added 4 complexity cases and 1 show/hide case = 13 total test invocations.
- Run php database/reset-test-user.php then mvn -f automation-tests/pom.xml test with the local server running. Do not manually use admin while tests run.
