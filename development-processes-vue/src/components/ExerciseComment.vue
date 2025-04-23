<script>
import Comment from "@/classes/Comment.js";

export default {
  props: {
    comment: {
      type: Comment,
      required: true,
    },
  },
}
</script>

<template>
  <div class="p-4">
    <h3 class="text-sm md:text-base mb-2 font-medium text-gray-600 dark:text-gray-400">
      {{
        comment.author === "Stagiaire" ? "Vous" : comment.author
      }}
    </h3>

    <p class="text-sm text-gray-900 dark:text-gray-200">{{ comment.comment }}</p>
  </div>
</template>
