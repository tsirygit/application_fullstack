
import ReplyCommentView from '@/views/commentaires/ReplyCommentView.vue'
import EditCommentView from '@/views/commentaires/EditCommentView.vue'
import DashboardView from '@/views/DashboardView.vue'
import EditPost from '@/views/EditPost.vue'
import ForgotpasswordView from '@/views/ForgotpasswordView.vue'
import LoginView from '@/views/LoginView.vue'
import RegisterView from '@/views/RegisterView.vue'
import ResetPasswordView from '@/views/ResetPasswordView.vue'
import ShowPublicationView from '@/views/ShowPublicationView.vue'
import { createRouter, createWebHistory } from 'vue-router'
import EditReplyCommentView from '@/views/commentaires/EditReplyCommentView.vue'


const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'login',
      component:LoginView
    },
    {
      path: '/register',
      name: 'register',
      component:RegisterView
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: DashboardView,
    },
    {
      path: '/publication/:id', 
      name: 'show-publication',
      component: ShowPublicationView,
      props:true,
    },
    {
      path: '/edit-publication/:id', 
      name: 'edit-publication',
      component: EditPost,
    },
    {
      path: '/edit-commentaire/:id', 
      name: 'edit-commentaire',
      component: EditCommentView,
    },
    {
      
      path: '/edit-comment/:id', 
      name: 'edit-comment',
      component: EditCommentView,
    },
     
    {
      path : '/reply-comment/:id',
      name: 'reply-comment',
      component: ReplyCommentView,
      props: true,
    },
    
    {
      path: '/edit-reply-comment/:id', 
      name: 'edit-reply-comment',
      component: EditReplyCommentView,
    },
    {
      path: '/forgot-password',
      name: 'SendEmail',
      component: ForgotpasswordView
    },
    {
      path: '/api/password/reset/',
      name: 'ResetPassword',
      component: ResetPasswordView,
      props: true,
    },
    
  ],
})

export default router
