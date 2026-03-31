#define WIN32_LEAN_AND_MEAN
#include <windows.h>
#include <wininet.h>
#include <string>
#include <iostream>

#pragma comment(lib, "wininet.lib")

static const char* server_url =
    "http://localhost/auth/index.php?action=login";

std::string get_hwid() {
    char volName[MAX_PATH + 1] = {0};
    char fsName[MAX_PATH + 1] = {0};
    DWORD serial = 0;
    DWORD maxComp = 0;
    DWORD flags = 0;
    if (!GetVolumeInformationA("C:\\", volName, MAX_PATH, &serial, &maxComp, &flags, fsName, MAX_PATH)) {
        return "unknown";
    }
    char buf[32];   
    wsprintfA(buf, "%08X", serial);
    return std::string(buf);
}

std::string url_encode(const std::string& s) {
    static const char* hex = "0123456789ABCDEF";
    std::string out;
    for (unsigned char c : s) {
        if ((c >= 'A' && c <= 'Z') || (c >= 'a' && c <= 'z') || (c >= '0' && c <= '9') || c == '-' || c == '_' || c == '.' || c == '~') {
            out += (char)c;
        } else if (c == ' ') {
            out += '+';
        } else {
            out += '%';
            out += hex[c >> 4];
            out += hex[c & 15];
        }
    }
    return out;
}

bool do_auth(const std::string& key, std::string& response) {
    response.clear();
    std::string q = std::string(server_url) + "&key=" + url_encode(key) + "&hwid=" + url_encode(get_hwid());

    HINTERNET inet = InternetOpenA("AuthClient/1", INTERNET_OPEN_TYPE_DIRECT, NULL, NULL, 0);
    if (!inet) {
        return false;
    }
    HINTERNET url = InternetOpenUrlA(inet, q.c_str(), NULL, 0, INTERNET_FLAG_RELOAD, 0);
    if (!url) {
        InternetCloseHandle(inet);
        return false;
    }
    char buf[512];
    DWORD read = 0;
    while (InternetReadFile(url, buf, sizeof(buf) - 1, &read) && read > 0) {
        buf[read] = 0;
        response += buf;
    }
    InternetCloseHandle(url);
    InternetCloseHandle(inet);
    return true;
}

int main() {
    SetConsoleOutputCP(65001);
    std::string key;
    std::cout << "Key girin: ";
    std::getline(std::cin, key);



    std::string resp;
    if (!do_auth(key, resp)) {
        std::cout << "Baglanti hatasi\n";
        std::cout << "\nKapatmak icin Enter...";
        std::cin.get();
        return 1;
    }

    while (!resp.empty() && (resp.back() == '\r' || resp.back() == '\n')) {
        resp.pop_back();
    }

    if (resp == "ok") {
        std::cout << "Basarili\n";
    } else if (resp == "expired") {
        std::cout << "Suresi dolmus\n";
    } else if (resp == "wrong_hwid") {
        std::cout << "HWID uyusmuyor\n";
    } else if (resp == "invalid_key") {
        std::cout << "Gecersiz key\n";
    } else {
        std::cout << "Cevap: " << resp << "\n";
    }
    std::cout << "\nKapatmak icin Enter...";
    std::cin.get();
    return 0;
}
