import { CloudflareTurnstileClient } from "../../submodules/rapdv/client/elements/CloudflareTurnstileClient.js"
import { ClientPage } from "../../submodules/rapdv/client/elements/ClientPage.js"

export class PageLogin extends ClientPage {
  getPageId() {
    return "login"
  }

  execute() {
    CloudflareTurnstileClient.init()
  }
}
