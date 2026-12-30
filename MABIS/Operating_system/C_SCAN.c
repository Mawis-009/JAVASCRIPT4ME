#include <stdio.h>
#include <stdlib.h>

int main()
{
    int headposition, n, i, j, k;
    int queue[50], queue1[50], queue2[50];
    int temp, temp1 = 0, temp2 = 0;
    int maxrange = 199;
    int difference, seek = 0;

    printf("Enter the head position: ");
    scanf("%d", &headposition);

    printf("Enter the number of requests: ");
    scanf("%d", &n);

    printf("Enter the request queue:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%d", &queue[i]);
    }

    /* Sort the request queue */
    for (i = 0; i < n - 1; i++)
    {
        for (j = i + 1; j < n; j++)
        {
            if (queue[i] > queue[j])
            {
                temp = queue[i];
                queue[i] = queue[j];
                queue[j] = temp;
            }
        }
    }

    /* Divide requests into two parts */
    for (i = 0; i < n; i++)
    {
        if (queue[i] < headposition)
        {
            queue1[temp1++] = queue[i];
        }
        else
        {
            queue2[temp2++] = queue[i];
        }
    }

    /* Create C-SCAN order */
    k = 0;

    queue[k++] = headposition;

    /* Requests greater than or equal to head */
    for (i = 0; i < temp2; i++)
    {
        queue[k++] = queue2[i];
    }

    /* Move to the end of disk */
    queue[k++] = maxrange;

    /* Circular return to beginning */
    queue[k++] = 0;

    /* Requests smaller than head */
    for (i = 0; i < temp1; i++)
    {
        queue[k++] = queue1[i];
    }

    /* Print seek sequence */
    printf("\nSeek Sequence:\n");
    printf("%d", queue[0]);

    for (i = 0; i < k - 1; i++)
    {
        difference = abs(queue[i + 1] - queue[i]);
        seek = seek + difference;

        printf(" -> %d", queue[i + 1]);
    }

    printf("\n\nTotal Seek Time = %d", seek);

    printf("\nAverage Seek Time = %.2f\n",
           (float)seek / n);

    return 0;
}
