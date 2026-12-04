import { AppClient } from "../submodules/rapdv/client/app/AppClient.js"
import { PageEditPost } from "./pages/PageEditPost.js"
import { PageLogin } from "./pages/PageLogin.js"

const pages = [
  new PageEditPost(),
  new PageLogin()
]

const app = new AppClient()
app.start(pages)
